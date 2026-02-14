<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chats', function (Blueprint $table) {
            $table->id();

            // 1 user chat dengan user lain (one-to-one OR many)
            $table->unsignedBigInteger('user_id');      // pengirim pertama
            $table->unsignedBigInteger('receiver_id');  // tujuan

            $table->string('room_code')->unique(); // kode room unik
            $table->timestamp('last_message_at')->nullable(); // waktu chat terakhir

            $table->timestamps();

            // FK
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('receiver_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
