<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

// Seeds ONLY the book genres (categories). Products/books must still be
// uploaded by hand through the Add Book form, as the exam requires.
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Fiction',
            'Romance',
            'Mystery & Thriller',
            'Fantasy & Sci-Fi',
            'Non-Fiction',
            'Self-Help',
            'Children\'s Books',
            'Filipiniana',
            'Manga & Comics',
            'Poetry',
        ];

        foreach ($genres as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
