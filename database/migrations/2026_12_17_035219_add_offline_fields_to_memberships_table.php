<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memberships', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('memberships', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('member_name', 150)->nullable()->after('user_id');
            $table->string('member_phone', 30)->nullable()->after('member_name');
            $table->string('member_email', 150)->nullable()->after('member_phone');
            $table->text('member_address')->nullable()->after('member_email');
            $table->string('registration_source', 20)->default('online')->after('status'); // online, offline
            $table->string('payment_status', 20)->default('paid')->after('registration_source'); // pending, paid, failed
            $table->unsignedBigInteger('payment_amount')->nullable()->after('payment_status');
            $table->string('payment_method', 30)->nullable()->after('payment_amount');
            $table->timestamp('payment_date')->nullable()->after('payment_method');
            $table->foreignId('processed_by')->nullable()->after('payment_date')->constrained('users')->nullOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('memberships', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['processed_by']);
            $table->dropColumn([
                'member_name', 'member_phone', 'member_email', 'member_address',
                'registration_source', 'payment_status', 'payment_amount', 'payment_method', 'payment_date', 'processed_by',
            ]);
        });

        Schema::table('memberships', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
