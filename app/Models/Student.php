<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['Name', 'BirthDay', 'Address', 'Email', 'Phone', 'Image'];

    protected $dates = ['BirthDay'];

    protected $casts = [
        'BirthDay' => 'date', 
    ];

    public function borrowBooks()
    {
        return $this->hasMany(BorrowBook::class, 'Student_id');
    }
}