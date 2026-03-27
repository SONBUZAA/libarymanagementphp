<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BorrowDetail;

class BorrowDetailSeeder extends Seeder
{
    public function run(): void
    {
        BorrowDetail::insert([
            [
                'BorrowBook_id' => 1,
                'Book_id' => 1,
                'Quantity' => 2,
            ],
            [
                'BorrowBook_id' => 2,
                'Book_id' => 2,
                'Quantity' => 1,
            ],
        ]);
    }
}