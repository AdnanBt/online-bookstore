<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cartItems = auth()->user()->carts()->with('book')->get();
        $total = $cartItems->sum(function ($item) {
            return $item->book->price * $item->quantity;
        });
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add book to cart.
     */
    public function store(Request $request, Book $book)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $book->stock
        ]);

        // Check if book already in cart
        $existingCartItem = auth()->user()->carts()->where('book_id', $book->id)->first();

        if ($existingCartItem) {
            $newQuantity = $existingCartItem->quantity + $request->quantity;
            
            // Check stock availability
            if ($newQuantity > $book->stock) {
                return redirect()->back()->with('error', 'Not enough stock available!');
            }
            
            $existingCartItem->update([
                'quantity' => $newQuantity
            ]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'book_id' => $book->id,
                'quantity' => $request->quantity
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Book added to cart successfully!');
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cart->book->stock
        ]);

        $cart->update([
            'quantity' => $request->quantity
        ]);

        return redirect()->back()->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove book from cart.
     */
    public function destroy(Cart $cart)
    {
        // Check if user owns this cart item
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }
        
        $cart->delete();
        return redirect()->back()->with('success', 'Book removed from cart successfully!');
    }
}