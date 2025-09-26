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
        Schema::create('push_notification_sent_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('notification_id')->nullable()->comment('kbp_push_notification_lists table id');
            $table->foreign('notification_id')->references('id')->on('push_notification_lists')->onDelete('cascade');

            $table->unsignedBigInteger('user_id')->nullable()->comment('kbp_users table id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');


            $table->json('request')->nullable();
            $table->json('response')->nullable();
            $table->string('message')->nullable();
            $table->string('send_via')->nullable();
            $table->enum('is_read', ['0', '1'])->default('0');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('push_notification_sent_histories');
    }
};
