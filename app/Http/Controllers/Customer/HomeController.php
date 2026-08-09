<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->featured()->with('category', 'images')->latest()->take(8)->get();
        $bestsellerProducts = Product::active()->bestseller()->with('category', 'images')->latest()->take(8)->get();
        $newProducts = Product::active()->new()->with('category', 'images')->latest()->take(8)->get();
        $discountProducts = Product::active()->discount()->with('category', 'images')->latest()->take(8)->get();
        $categories = Category::active()->get();

        return view('customer.home', compact('featuredProducts', 'bestsellerProducts', 'newProducts', 'discountProducts', 'categories'));
    }
}
