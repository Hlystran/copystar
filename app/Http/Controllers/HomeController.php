<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestProducts = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('home', compact('latestProducts'));
    }

    public function about()
    {
        $latestProducts = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('about', compact('latestProducts'));
    }

    public function contacts()
    {
        return view('contacts');
    }
}
