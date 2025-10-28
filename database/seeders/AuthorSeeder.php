<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author; // ✅ tambahkan baris ini

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::insert([
            ['name' => 'J.K. Rowling', 'biography' => 'Penulis Harry Potter'],
            ['name' => 'George Orwell', 'biography' => 'Penulis 1984 dan Animal Farm'],
            ['name' => 'Agatha Christie', 'biography' => 'Ratu misteri'],
            ['name' => 'Stephen King', 'biography' => 'Master horror'],
            ['name' => 'Jane Austen','biography' => 'Penulis Pride and Prejudice'],

        ]);
    }
}
