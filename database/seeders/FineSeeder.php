<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fine;

class FineSeeder extends Seeder
{
    public function run(): void
    {
        Fine::insert([
            [
                'BorrowBook_id' => 1,
                'Amount' => 5000.00,
                'Reason' => 'Trả sách muộn',
                'IsPaid' => false,
            ],
        ]);
    }
}