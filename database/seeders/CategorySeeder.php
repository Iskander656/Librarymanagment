<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $objs = [
            'horror',
            'romance',
            'adventure',
        ];

        foreach($objs as $obj){
            Category::create([
                'name' => $obj,
            ]);
        }
    }
}
