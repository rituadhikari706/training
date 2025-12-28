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
              $table->foreignId('category_id')->constrained('categories')->onDelete('restrict')->onUpdate('cascade');
              $table->foreignId('sub_category_id')->constrained('sub_categories')->onDelete('restrict')->onUpdate('cascade');
            $table->string('title');
            $table->string('price');
            $table->string('thumbnail')->nullable(false);
           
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
