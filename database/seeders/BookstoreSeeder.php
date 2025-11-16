<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Book;

class BookstoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $fiction = Category::create(['name' => 'Fiction', 'description' => 'Fiction books']);
        $technology = Category::create(['name' => 'Technology', 'description' => 'Technology and programming books']);
        $science = Category::create(['name' => 'Science', 'description' => 'Science and education books']);
        $business = Category::create(['name' => 'Business', 'description' => 'Business and management books']);

        // Create sample books
        Book::create([
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'price' => 12.99,
            'category_id' => $fiction->id,
            'stock' => 25,
            'description' => 'A classic novel of the Jazz Age'
        ]);

        Book::create([
            'title' => 'Laravel for Beginners',
            'author' => 'John Doe',
            'price' => 29.99,
            'category_id' => $technology->id,
            'stock' => 15,
            'description' => 'Learn Laravel framework from scratch'
        ]);

        Book::create([
            'title' => 'Atomic Habits',
            'author' => 'James Clear',
            'price' => 18.50,
            'category_id' => $business->id,
            'stock' => 30,
            'description' => 'Build good habits and break bad ones'
        ]);

        Book::create([
            'title' => 'A Brief History of Time',
            'author' => 'Stephen Hawking',
            'price' => 15.75,
            'category_id' => $science->id,
            'stock' => 20,
            'description' => 'Exploring the nature of time and the universe'
        ]);

        Book::create([
            'title' => 'PHP Web Development',
            'author' => 'Jane Smith',
            'price' => 34.99,
            'category_id' => $technology->id,
            'stock' => 10,
            'description' => 'Modern PHP development techniques'
        ]);
    }
}