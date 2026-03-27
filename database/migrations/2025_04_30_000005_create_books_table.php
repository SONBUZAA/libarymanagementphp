<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('BookName');
            $table->decimal('Price', 8, 2);
            $table->string('Image')->nullable();
            $table->date('ReleaseDate');
            $table->integer('Quantity');
            $table->foreignId('Publisher_id')->nullable()->constrained('publishers')->onDelete('set null');
            $table->foreignId('Author_id')->nullable()->constrained('authors')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};