<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['CategoryName', 'Description'];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'category_book', 'Category_id', 'Book_id');
    }
}