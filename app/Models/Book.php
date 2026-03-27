<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'BookName',
        'Price',
        'Image',
        'ReleaseDate',
        'Quantity',
        'Publisher_id',
        'Author_id',
    ];

    protected $dates = ['ReleaseDate'];

    protected $casts = [
        'ReleaseDate' => 'date',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class, 'Author_id');
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'Publisher_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_book', 'Book_id', 'Category_id');
    }

    public function borrowDetails()
    {
        return $this->hasMany(BorrowDetail::class, 'Book_id');
    }
}