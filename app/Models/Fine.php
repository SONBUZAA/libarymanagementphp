<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = ['BorrowBook_id', 'Amount', 'Reason', 'IsPaid'];

    public function borrowBook()
    {
        return $this->belongsTo(BorrowBook::class, 'BorrowBook_id');
    }
}