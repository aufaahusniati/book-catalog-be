<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 1 User untuk keperluan Login nanti
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
        ]);

        // 2. Buat Data Author Dummy
        $author1 = Author::create(['name' => 'J.K. Rowling', 'bio' => 'Penulis asal Inggris.']);
        $author2 = Author::create(['name' => 'Raditya Dika', 'bio' => 'Penulis komedi asal Indonesia.']);

        // 3. Buat Data Publisher Dummy
        $publisher1 = Publisher::create(['name' => 'Bloomsbury', 'address' => 'London, UK']);
        $publisher2 = Publisher::create(['name' => 'Bukune', 'address' => 'Jakarta, Indonesia']);

        // 4. Buat Data Book Dummy dan hubungkan ke Author & Publisher
        Book::create([
            'title' => 'Harry Potter and the Sorcerer\'s Stone',
            'author_id' => $author1->id,
            'publisher_id' => $publisher1->id,
        ]);

        Book::create([
            'title' => 'Kambing Jantan',
            'author_id' => $author2->id,
            'publisher_id' => $publisher2->id,
        ]);
    }
}
