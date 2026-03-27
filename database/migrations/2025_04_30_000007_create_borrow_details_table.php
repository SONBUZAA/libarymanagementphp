<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrow_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('BorrowBook_id')->constrained('borrow_books')->onDelete('cascade');
            $table->foreignId('Book_id')->constrained('books')->onDelete('cascade');
            $table->integer('Quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrow_details');
    }
};