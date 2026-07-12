<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        // Allow admins to view carts? (maybe for support)
        // But prevent them from having their own cart items
        if (Auth::user()->is_admin) {
            // Redirect admins to admin dashboard
            return redirect()->route('admin.dashboard')
                ->with('info', 'Admins use the admin panel to manage products.');
        }
        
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
        // BLOCK ADMIN FROM ADDING TO CART
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Admins cannot add items to cart. Use the admin panel to manage books.');
        }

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

        return redirect()->route('cart.index')->with('success', 'Book added to cart!');
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, Cart $cart)
    {
        // BLOCK ADMIN
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Admins cannot modify cart.');
        }

        // Ensure user owns this cart item
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cart->book->stock
        ]);

        $cart->update([
            'quantity' => $request->quantity
        ]);

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    /**
     * Remove item from cart.
     */
    public function destroy(Cart $cart)
    {
        // BLOCK ADMIN
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Admins cannot modify cart.');
        }

        // Ensure user owns this cart item
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();
        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }
}
