<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publisher;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        Publisher::insert([
            ['PublisherName' => 'NXB Kim Dong', 'Description' => 'Nhà xuất bản sách thiếu nhi'],
            ['PublisherName' => 'NXB Tre', 'Description' => 'Nhà xuất bản sách văn học'],
            ['PublisherName' => 'NXB Khoa Hoc', 'Description' => 'Nhà xuất bản sách khoa học'],
        ]);
    }
}