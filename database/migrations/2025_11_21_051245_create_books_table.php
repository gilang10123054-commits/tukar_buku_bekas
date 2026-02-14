<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('gambar')->nullable();
            $table->string('judul');
            $table->string('penulis');
            $table->string('kota');
            $table->string('kategori');
            $table->string('kondisi');
            $table->integer('jumlah');
            $table->enum('tipe', ['tukar']);
            $table->text('deskripsi');
            $table->enum('status', ['tersedia', 'tidak tersedia'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
