<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dijalankan saat: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('grup', function (Blueprint $table) {
            $table->id(); // Primary key, auto increment
            $table->string('nama_grup', 100); // VARCHAR(100)
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('grup');
    }
};