<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('stock', '>', 0)->with('category');

        // Фильтрация по категориям
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Сортировка
        switch ($request->get('sort', 'newest')) {
            case 'year':
                $query->orderBy('year', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'price':
                $query->orderBy('price', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->get();
        $categories = Category::all();

        return view('catalog.index', compact('products', 'categories'));
    }
}
