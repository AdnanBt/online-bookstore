<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $programming = Category::firstOrCreate(['name' => 'Programming']);
        $software = Category::firstOrCreate(['name' => 'Software Engineering']);
        $fiction = Category::firstOrCreate(['name' => 'Fiction']);
        $literature = Category::firstOrCreate(['name' => 'Classic Literature']);
        $selfdev = Category::firstOrCreate(['name' => 'Self Development']);
        $finance = Category::firstOrCreate(['name' => 'Finance']);

        // Create books with category_id
        Book::create([
            'title' => 'Laravel Basics',
            'author' => 'John Doe',
            'price' => 20,
            'category_id' => $programming->id,
        ]);

        Book::create([
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'price' => 25,
            'category_id' => $software->id,
        ]);

        Book::create([
            'title' => '1984',
            'author' => 'George Orwell',
            'price' => 15,
            'category_id' => $fiction->id,
        ]);

        Book::create([
            'title' => 'To Kill a Mockingbird',
            'author' => 'Harper Lee',
            'price' => 18,
            'category_id' => $literature->id,
        ]);

        Book::create([
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'price' => 12,
            'category_id' => $literature->id,
        ]);

        Book::create([
            'title' => 'Design Patterns',
            'author' => 'Erich Gamma',
            'price' => 30,
            'category_id' => $software->id,
        ]);

        Book::create([
            'title' => 'The Pragmatic Programmer',
            'author' => 'Andrew Hunt',
            'price' => 28,
            'category_id' => $programming->id,
        ]);

        Book::create([
            'title' => 'Atomic Habits',
            'author' => 'James Clear',
            'price' => 22,
            'category_id' => $selfdev->id,
        ]);

        Book::create([
            'title' => 'Rich Dad Poor Dad',
            'author' => 'Robert Kiyosaki',
            'price' => 19,
            'category_id' => $finance->id,
        ]);

        Book::create([
            'title' => 'The Alchemist',
            'author' => 'Paulo Coelho',
            'price' => 16,
            'category_id' => $fiction->id,
        ]);
    }
}