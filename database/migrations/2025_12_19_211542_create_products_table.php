<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // اسم المنتج
        $table->decimal('price', 8, 2); // السعر
        $table->text('description')->nullable(); // الوصف اختياري
        $table->string('image')->nullable(); // الصورة اختياري
        $table->string('category')->nullable(); // الفئة اختياري
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
