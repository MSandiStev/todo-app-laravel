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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // Kategori dimiliki per user, jadi tiap user bisa punya kategori sendiri-sendiri
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            // Warna badge, disimpan hex biar gampang dipake di CSS (mis: #ff5733)
            $table->string('color', 7)->default('#6c757d');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};