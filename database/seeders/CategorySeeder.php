<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['CategoryName' => 'Văn học', 'Description' => 'Sách văn học'],
            ['CategoryName' => 'Khoa học', 'Description' => 'Sách khoa học'],
            ['CategoryName' => 'Thiếu nhi', 'Description' => 'Sách thiếu nhi'],
        ]);
    }
}