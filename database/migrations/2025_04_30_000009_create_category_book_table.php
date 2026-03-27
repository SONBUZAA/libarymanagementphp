<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_book', function (Blueprint $table) {
            $table->id();
            $table->foreignId('Book_id')->constrained('books')->onDelete('cascade');
            $table->foreignId('Category_id')->constrained('categories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_book');
    }
};