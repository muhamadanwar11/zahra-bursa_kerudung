<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentGatewayService
{
    public function createTransaction(Order $order, string $channel): Payment
    {
        $mode = config('payment.mode', 'sandbox');
        $reference = 'PAY-ZBK-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));

        $requestPayload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
            ],
            'payment_channel' => $channel,
        ];

        $snapToken = null;
        $provider = 'simpay_sandbox';

        if ($mode === 'midtrans' && ! empty(config('payment.midtrans.server_key'))) {
            $provider = 'midtrans';
            $snapToken = $this->requestMidtransSnapToken($requestPayload);
        }

        return Payment::create([
            'order_id' => $order->id,
            'gateway_provider' => $provider,
            'payment_reference' => $reference,
            'payment_channel' => $channel,
            'va_or_payment_code' => $this->generateChannelPaymentCode($channel, $order->id),
            'amount' => $order->total_amount,
            'transaction_status' => 'pending',
            'snap_token' => $snapToken,
            'payload_request' => $requestPayload,
            'expired_at' => now()->addHours(24),
        ]);
    }

    /**
     * Process payment notification callback (webhook) and synchronize Order status.
     */
    public function handleCallback(Payment $payment, string $transactionStatus, array $rawPayload = []): Payment
    {
        $normalized = strtolower($transactionStatus);
        $order = $payment->order;

        $payment->transaction_status = $normalized;
        $payment->payload_callback = array_merge([
            'received_at' => now()->toIso8601String(),
            'payment_reference' => $payment->payment_reference,
            'order_number' => $order->order_number,
            'transaction_status' => $normalized,
            'gross_amount' => $payment->amount,
        ], $rawPayload);

        if (in_array($normalized, ['settlement', 'capture'], true)) {
            $payment->settled_at = $payment->settled_at ?? now();
            $payment->save();

            $nextStatus = $order->status;
            if ($order->status === 'pending_payment') {
                $nextStatus = $order->delivery_method === 'shipping' ? 'awaiting_shipping_fee' : 'processing';
            }

            $order->update([
                'payment_status' => 'paid',
                'status' => $nextStatus,
                'paid_at' => $order->paid_at ?? now(),
            ]);
        } elseif ($normalized === 'pending') {
            $payment->save();

            $order->update([
                'payment_status' => 'pending',
            ]);
        } elseif (in_array($normalized, ['expire', 'expired'], true)) {
            $payment->save();

            $order->update([
                'payment_status' => 'expired',
                'status' => 'cancelled',
            ]);

            app(OrderService::class)->restoreStockForOrder($order, 'Pembayaran kedaluwarsa (Payment Gateway)');
        } elseif (in_array($normalized, ['deny', 'cancel', 'failure'], true)) {
            $payment->save();

            $order->update([
                'payment_status' => 'failed',
                'status' => 'cancelled',
            ]);

            app(OrderService::class)->restoreStockForOrder($order, 'Pembayaran dibatalkan / ditolak (Payment Gateway)');
        }

        return $payment->fresh();
    }

    private function generateChannelPaymentCode(string $channel, int $orderId): string
    {
        $suffix = str_pad((string) $orderId, 6, '0', STR_PAD_LEFT) . random_int(10, 99);

        return match ($channel) {
            'va_bca' => '39010812' . $suffix,
            'va_bni' => '88080812' . $suffix,
            'va_bri' => '26215812' . $suffix,
            'va_mandiri' => '70012812' . $suffix,
            'qris' => 'QRIS-ZBK-' . strtoupper(substr(md5((string) $orderId . microtime()), 0, 12)),
            'gopay' => 'GOPAY-ZBK-' . $suffix,
            'dana' => 'DANA-ZBK-' . $suffix,
            'credit_card' => 'CC-AUTH-' . $suffix,
            default => 'PAY-' . $suffix,
        };
    }

    private function requestMidtransSnapToken(array $payload): ?string
    {
        $serverKey = config('payment.midtrans.server_key');
        $baseUrl = config('payment.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->post($baseUrl, $payload);

            if ($response->successful()) {
                return $response->json('token');
            }
        } catch (\Throwable) {
            // Fall back cleanly to internal sandbox flow when Midtrans endpoint is unreachable
        }

        return null;
    }
}

