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
        Schema::create('otps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('kbp_users table id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->integer('otp');
            $table->timestamp('otp_expiry_time');
            $table->string('otp_type');
            $table->enum('status', ['0', '1']);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otps');
    }
};
