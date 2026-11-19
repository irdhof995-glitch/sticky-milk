<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('varian_rasa');
            $table->string('ukuran_cup'); // Small, Medium, Jumbo
            $table->unsignedInteger('harga');
            $table->timestamps();

            $table->unique(['varian_rasa', 'ukuran_cup']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};