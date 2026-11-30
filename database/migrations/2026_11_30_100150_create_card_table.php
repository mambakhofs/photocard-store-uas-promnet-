<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grup_id') // kolom relasi ke tabel grup
                ->constrained('grup')
                ->cascadeOnDelete();
            $table->string('code', 150);
            $table->string('nama_member', 150);
            $table->string('nama_grup', 100);
            $table->string('album_era', 100);
            $table->integer('harga');
            $table->string('gambar', 150);
            $table->unsignedInteger('stok')->default(0);
            $table->string('cover')->nullable(); // nama file gambar sampul
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card');
    }
};