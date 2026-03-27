<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BorrowBook;

class BorrowBookSeeder extends Seeder
{
    public function run(): void
    {
        BorrowBook::insert([
            [
                'Student_id' => 1,
                'BorrowDate' => '2025-04-20',
                'ReturnDate' => null,
                'IsReturned' => false,
            ],
            [
                'Student_id' => 2,
                'BorrowDate' => '2025-04-15',
                'ReturnDate' => '2025-04-25',
                'IsReturned' => true,
            ],
        ]);
    }
}