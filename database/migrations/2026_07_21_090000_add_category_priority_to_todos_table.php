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
        Schema::table('todos', function (Blueprint $table) {
            // Kategori bebas (mis: Kerja, Kuliah, Pribadi)
            $table->string('category')->default('Umum')->after('title');

            // Prioritas: rendah, sedang, tinggi
            $table->enum('priority', ['rendah', 'sedang', 'tinggi'])
                ->default('sedang')
                ->after('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn(['category', 'priority']);
        });
    }
};