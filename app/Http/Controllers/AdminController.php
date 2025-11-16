<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Book;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_books' => Book::count(),
            'total_orders' => Order::count(),
            'recent_users' => User::latest()->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Display all users
     */
    public function users()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    /**
     * Display all orders
     */
    public function orders()
    {
        $orders = Order::with(['user', 'orderItems.book'])->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    /**
     * Toggle user admin status
     */
    public function toggleAdmin(User $user)
    {
        $user->update(['is_admin' => !$user->is_admin]);
        return back()->with('success', 'User admin status updated!');
    }

    /**
     * Delete user
     */
    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted successfully!');
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated!');
    }

    /**
     * Delete order
     */
    public function deleteOrder(Order $order)
    {
        $order->delete();
        return back()->with('success', 'Order deleted successfully!');
    }
}