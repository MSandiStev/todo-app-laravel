<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        Schema::table('todos', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->after('title')
                ->constrained('categories')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });

        Schema::table('todos', function (Blueprint $table) {
            $table->string('category')->default('Umum')->after('title');
        });
    }
};