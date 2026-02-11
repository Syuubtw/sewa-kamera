<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // list katalog
    public function index()
    {
        $products = Product::orderBy('title')->get();
        return view('products.index', compact('products'));
    }

    // show detail
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    // optional route: direct open rent form from product
    public function rentForm($id)
    {
        $product = Product::findOrFail($id);
        return view('rents.create', compact('product'));
    }

    // process simple (ke DB via RentController atau sini)
}
