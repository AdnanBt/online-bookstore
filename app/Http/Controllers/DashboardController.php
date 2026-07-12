<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // If admin, go to admin dashboard
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        
        // If regular user, redirect to books page (no dashboard for users)
        return redirect()->route('books.index')->with('success', 'Welcome to Online Bookstore!');
    }
}