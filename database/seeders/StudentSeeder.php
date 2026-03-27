<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::insert([
            [
                'Name' => 'Nguyen Van Duy',
                'BirthDay' => '2003-12-11',
                'Address' => 'Nam Dinh',
                'Email' => 'duy@gmail.com',
                'Phone' => '0816167103',
                'Image' => null,
            ],
            [
                'Name' => 'Tran Thi Hoa',
                'BirthDay' => '2002-05-20',
                'Address' => 'Ha Noi',
                'Email' => 'hoa@gmail.com',
                'Phone' => '0901234567',
                'Image' => null,
            ],
        ]);
    }
}