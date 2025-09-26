<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('transaction_id')->unique();
            $table->enum('type', [
                'credit_card_bill',
                'electricity_bill',
                'gas_bill',
                'broadband_bill',
                'dth_recharge',
                'rent_payment',
                'vendor_payment'
            ]);
            $table->decimal('amount', 12, 2);
            $table->enum('status', [
                'pending',
                'success',
                'failed',
                'refund_requested',
                'refunded'
            ])->default('pending');
            $table->string('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};