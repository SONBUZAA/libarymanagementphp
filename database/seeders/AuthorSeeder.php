<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::insert([
            ['AuthorName' => 'Nguyen Van A', 'Description' => 'Tác giả nổi tiếng'],
            ['AuthorName' => 'Tran Thi B', 'Description' => 'Tác giả sách khoa học'],
            ['AuthorName' => 'Le Van C', 'Description' => 'Tác giả sách văn học'],
        ]);
    }
}