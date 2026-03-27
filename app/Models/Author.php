<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = ['AuthorName', 'Description'];

    public function books()
    {
        return $this->hasMany(Book::class, 'Author_id');
    }
}