<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('gateway_provider', 40)->default('simpay_sandbox');
            $table->string('payment_reference', 80)->unique();
            $table->string('payment_channel', 50); // va_bca, va_bri, va_bni, va_mandiri, qris, gopay, dana, credit_card
            $table->string('va_or_payment_code', 120)->nullable();
            $table->unsignedBigInteger('amount');
            $table->string('transaction_status', 30)->default('pending')->index(); // pending, settlement, deny, cancel, expire
            $table->string('snap_token', 120)->nullable();
            $table->json('payload_request')->nullable();
            $table->json('payload_callback')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('settled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

