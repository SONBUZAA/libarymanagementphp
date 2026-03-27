<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('BorrowBook_id')->constrained('borrow_books')->onDelete('cascade');
            $table->decimal('Amount', 8, 2);
            $table->text('Reason')->nullable();
            $table->boolean('IsPaid')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};