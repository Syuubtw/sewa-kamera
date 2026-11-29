<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $featuredProducts = Product::with('category')
            ->where('is_featured', true)
            ->where('status', 'available')
            ->take(6)
            ->get();
        
        $latestProducts = Product::with('category')
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'total_rentals' => '1.500+',
            'total_gear' => Product::count() . '+ Unit',
            'customer_rating' => '4.9 / 5.0',
            'on_time_guarantee' => '100%',
        ];

        return view('home', compact('categories', 'featuredProducts', 'latestProducts', 'stats'));
    }
}
