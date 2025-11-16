<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the books (Homepage).
     */
    public function index()
    {
        $books = Book::with('category')->whereNotNull('category_id')->latest()->paginate(12); // ← Changed to paginate()
        $categories = Category::all();
        
        return view('books.index', compact('books', 'categories'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created book.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'category_name' => 'required|string|max:255',
        'stock' => 'required|integer|min:0',
        'description' => 'nullable|string',
    ]);

    // Find or create category
    $category = Category::firstOrCreate([
        'name' => $request->category_name
    ]);

    // Create book with the category
    Book::create([
        'title' => $validated['title'],
        'author' => $validated['author'],
        'price' => $validated['price'],
        'category_id' => $category->id,
        'stock' => $validated['stock'],
        'description' => $validated['description'],
    ]);

    return redirect()->route('books.index')->with('success', 'Book added successfully!');
}
    /**
     * Display the specified book.
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the book.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified book.
     */
    public function update(Request $request, Book $book)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'category_name' => 'required|string|max:255',
        'stock' => 'required|integer|min:0',
        'description' => 'nullable|string',
    ]);

    // Find or create category
    $category = Category::firstOrCreate([
        'name' => $request->category_name
    ]);

    $book->update([
        'title' => $validated['title'],
        'author' => $validated['author'],
        'price' => $validated['price'],
        'category_id' => $category->id,
        'stock' => $validated['stock'],
        'description' => $validated['description'],
    ]);

    return redirect()->route('books.index')->with('success', 'Book updated successfully!');
}
    /**
     * Remove the specified book.
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }

    /**
     * Search books with filters
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        $category = $request->get('category');
        $maxPrice = $request->get('max_price');
        
        $books = Book::whereNotNull('category_id')
                    ->when($query, function($q) use ($query) {
                        $q->where(function($q) use ($query) {
                            $q->where('title', 'like', "%$query%")
                              ->orWhere('author', 'like', "%$query%");
                        });
                    })
                    ->when($category, function($q) use ($category) {
                        $q->where('category_id', $category);
                    })
                    ->when($maxPrice, function($q) use ($maxPrice) {
                        $q->where('price', '<=', $maxPrice);
                    })
                    ->with('category')
                    ->latest()
                    ->paginate(12); // ← Changed to paginate()
        
        $categories = Category::all();
        
        return view('books.index', compact('books', 'categories'));
    }
}