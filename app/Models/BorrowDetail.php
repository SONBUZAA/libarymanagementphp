<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowDetail extends Model
{
    use HasFactory;

    protected $fillable = ['BorrowBook_id', 'Book_id', 'Quantity'];

    public function borrowBook()
    {
        return $this->belongsTo(BorrowBook::class, 'BorrowBook_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'Book_id');
    }
}