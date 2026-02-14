<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade'); // Buku target
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // User yang mengajukan
            $table->foreignId('user_book_id')->constrained('books')->onDelete('cascade'); // Buku pengaju
            $table->unsignedInteger('jumlah')->default(1);
            $table->text('pesan')->nullable();
            $table->string('lokasi');
            $table->boolean('konfirmasi')->default(false);
            $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
