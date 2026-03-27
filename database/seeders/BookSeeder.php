<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::insert([
            [
                'BookName' => 'Bay Vien Ngoc Rong',
                'Price' => 10.00,
                'Image' => null,
                'ReleaseDate' => '2025-02-01',
                'Quantity' => 12,
                'Publisher_id' => 1,
                'Author_id' => 1,
            ],
            [
                'BookName' => 'Khoa Hoc Ky Thuat',
                'Price' => 15.00,
                'Image' => null,
                'ReleaseDate' => '2024-10-01',
                'Quantity' => 8,
                'Publisher_id' => 3,
                'Author_id' => 2,
            ],
        ]);

        // Gán thể loại cho sách
        Book::find(1)->categories()->sync([1, 3]);
        Book::find(2)->categories()->sync([2]);
    }
}