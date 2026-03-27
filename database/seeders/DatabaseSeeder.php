<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AuthorSeeder::class,
            PublisherSeeder::class,
            CategorySeeder::class,
            StudentSeeder::class,
            BookSeeder::class,
            BorrowBookSeeder::class,
            BorrowDetailSeeder::class,
            FineSeeder::class,
        ]);
    }
}