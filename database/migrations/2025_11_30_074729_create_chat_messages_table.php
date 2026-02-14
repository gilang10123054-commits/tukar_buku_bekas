<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('chat_id');   // FK ke chats
            $table->unsignedBigInteger('sender_id'); // siapa yg kirim
            $table->text('message')->nullable();     // isi pesan text

            $table->string('file')->nullable();      // kalau ada gambar/file
            $table->string('type')->default('text'); // text / image / file

            $table->timestamps(); // otomatis ada created_at → utk TANGGAL & JAM

            // FK
            $table->foreign('chat_id')->references('id')->on('chats')->onDelete('cascade');
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
