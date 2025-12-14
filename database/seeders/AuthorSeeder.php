<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $objs = [
            [
                'name' => 'George Orwell',
                'bio' => 'Famous 20th-century novelist, known for sharp social and political critique.'
            ],
            [
                'name' => 'Fyodor Dostoevsky',
                'bio' => 'Russian classic author, explores deep psychological and moral themes.'
            ],
            [
                'name' => 'Aldous Huxley',
                'bio' => 'British writer/philosopher, often deals with future, society, philosophy.'
            ],
            [
                'name' => 'Paulo Coelho',
                'bio' => 'Contemporary writer; stories mix dreams, meaning of life, spirituality.'
            ],
            [
                'name' => 'Harper Lee',
                'bio' => 'Classic American author; explores morality, justice, childhood.'
            ],
            [
                'name' => 'Victor Hugo',
                'bio' => 'Great 19th-century writer; epic stories, deep humanism.'
            ],
            [
                'name' => 'Ernest Hemingway',
                'bio' => 'Influential 20th-century author; simple style, strong themes.'
            ],

            [
                'name' => 'J. R. R. Tolkien',
                'bio' => 'Legendary fantasy author; epic worlds, adventure.'
            ],
        ];

        foreach ($objs as $obj) {
            Author::create([
                'name' => $obj['name'],
                'bio' => $obj['bio'],
            ]);
        }
    }
}

