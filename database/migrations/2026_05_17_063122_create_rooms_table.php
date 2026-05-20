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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            // colokannya di sini bos, harus ada ini biar gak error errno: 150
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description');
            // $table->string('image')->nullable();
            $table->string('image_url')->nullable();
            $table->string('location')->nullable();
            $table->string('status')->default('Confirmed'); 
            $table->integer('price_daily')->nullable();
            $table->integer('price_monthly')->nullable(); // jadi nggak wajib diisi
            $table->integer('price_yearly')->nullable();  // jadi nggak wajib diisi
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};