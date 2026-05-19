<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'Nouveauté',
            'Best-seller',
            'Promotion',
            'Édition limitée',
            'Populaire',
            'Classique',
            'Recommandé',
        ];

        foreach ($tags as $tagName) {
            \App\Models\Tag::firstOrCreate(['name' => $tagName]);
        }

        // Attach random tags to books
        $books = \App\Models\Book::all();
        $allTagIds = \App\Models\Tag::pluck('id');

        foreach ($books as $book) {
            $book->tags()->sync($allTagIds->random(rand(1, 3)));
        }
    }
}
