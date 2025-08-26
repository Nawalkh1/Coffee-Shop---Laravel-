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
        Schema::create('coffee_items', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Coffee item name (e.g. Latte, Espresso)
            $table->text('description')->nullable(); // Optional description
            $table->decimal('price', 8, 2); // Price e.g. 4.50
            $table->enum('category', ['Coffee', 'Tea', 'Snacks', 'Desserts']); // Categories
            $table->string('image')->nullable(); // Store image path
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coffee_items');
    }
};
