<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\borrow_record;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BorrowRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $objs = [
            [
                'book_id' => Book::inRandomOrder()->first()->id,
                'borrower_name' => fake()->name(),
                'borrowed_at' => fake()->date('2025-11-15'),
                'returned_at' => fake()->date('2025-12-01'),
            ],
        ];

        foreach($objs as $obj){
            borrow_record::create([
                'book_id' => $obj['book_id'],
                'borrower_name' => $obj['borrower_name'],
                'borrowed_at' => $obj['borrowed_at'],
                'returned_at' => $obj['returned_at'],
            ]);
        }
    }
}
