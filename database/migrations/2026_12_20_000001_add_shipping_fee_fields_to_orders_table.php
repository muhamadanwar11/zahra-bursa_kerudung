<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_service', 80)->nullable()->after('courier');
            $table->unsignedBigInteger('shipping_fee_amount')->nullable()->after('shipping_cost');
            $table->string('shipping_fee_status', 30)->default('not_applicable')->after('shipping_fee_amount')->index();
            $table->timestamp('shipping_fee_notified_at')->nullable()->after('shipping_fee_status');
            $table->timestamp('shipping_fee_paid_at')->nullable()->after('shipping_fee_notified_at');
            $table->text('shipping_fee_note')->nullable()->after('shipping_fee_paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_service',
                'shipping_fee_amount',
                'shipping_fee_status',
                'shipping_fee_notified_at',
                'shipping_fee_paid_at',
                'shipping_fee_note',
            ]);
        });
    }
};
