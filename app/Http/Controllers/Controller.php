<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct()
    {
        // Share cart count with all views
        $this->shareCartCount();
    }

    protected function shareCartCount()
    {
        // Check if user is logged in and not an admin
        if (auth()->check()) {
            $user = auth()->user();
            
            // Check if user is admin using your is_admin field
            if ($user->is_admin) {
                $cartCount = 0; // Admins don't see cart
            } else {
                // Use your carts() relationship
                $cartCount = $user->carts()->count();
            }
        } else {
            $cartCount = 0; // Not logged in
        }

        // Share with all views
        view()->share('cartCount', $cartCount);
    }
}