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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_image')->nullable()->default('default.jpg'); // Aggiungi la colonna per l'immagine del prodotto
            $table->string('brand',100);
            $table->string('model',100);
            $table->string('category',50)->index();
            $table->decimal('price', 5, 2); // Campo prezzo con 8 cifre totali e 2 decimali
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
