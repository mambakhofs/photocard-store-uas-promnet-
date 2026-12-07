<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('card', function (Blueprint $table) {
            $table->foreignId('supplier_id')->nullable() // kolom relasi ke tabel supplier
                ->constrained('suppliers')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('card', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });
    }
};