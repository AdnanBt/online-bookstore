<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display all orders for admin
     */
    public function index()
    {
        $orders = Order::with(['user', 'orderItems.book'])
                      ->latest()
                      ->paginate(10);
        
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show specific order details
     */
    public function show(Order $order)
    {
        $order->load(['user', 'orderItems.book']);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }
}