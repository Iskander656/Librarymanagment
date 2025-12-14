<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $objs = [

                [
                    'title' => '1984',
                    'author_id' => 1,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1949,
                ],
                [
                    'title' => 'Animal Farm',
                    'author_id' => 1,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1945,
                ],
                [
                    'title' => 'Crime and Punishment',
                    'author_id' => 2,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1866,
                ],
                [
                    'title' => 'The Brothers Karamazov',
                    'author_id' => 2,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1880,
                ],
                [
                    'title' => 'Brave New World',
                    'author_id' => 3,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1932,
                ],
                [
                    'title' => 'The Alchemist',
                    'author_id' => 4,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1988,
                ],
                [
                    'title' => 'To Kill a Mockingbird',
                    'author_id' => 5,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1960,
                ],
                [
                    'title' => 'Les Misérables',
                    'author_id' => 6,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1862,
                ],
                [
                    'title' => 'The Old Man and the Sea',
                    'author_id' => 7,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1952,
                ],
                [
                    'title' => 'The Hobbit',
                    'author_id' => 8,
                    'category_id' => Category::inRandomOrder()->first()->id,
                    'published_year' => 1937,
                ],
        ];
        foreach ($objs as $obj) {
            Book::create([
                'title' => $obj['title'],
                'author_id' => $obj['author_id'],
                'category_id' => $obj['category_id'],
                'published_year' => $obj['published_year'],
            ]);
        }
    }
}
