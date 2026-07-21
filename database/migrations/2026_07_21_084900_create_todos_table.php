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
    Schema::create('todos', function (Blueprint $table) {
        $table->id();
        // user_id ini buat nempel si todo ke user yang lagi login
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('title'); // Buat nama tugasnya
        $table->boolean('is_completed')->default(false); // Status kelar atau belum
        $table->timestamps();
    });
}
};
