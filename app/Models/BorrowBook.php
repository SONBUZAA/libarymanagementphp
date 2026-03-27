<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowBook extends Model
{
    use HasFactory;

    protected $fillable = ['Student_id', 'BorrowDate', 'ReturnDate', 'IsReturned'];

    protected $dates = ['BorrowDate', 'ReturnDate'];

    protected $casts = [
        'BorrowDate' => 'date',
        'ReturnDate' => 'date'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'Student_id');
    }

    public function borrowDetails()
    {
        return $this->hasMany(BorrowDetail::class, 'BorrowBook_id');
    }

    public function fines()
    {
        return $this->hasMany(Fine::class, 'BorrowBook_id');
    }
}