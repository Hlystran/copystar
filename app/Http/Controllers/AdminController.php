<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Простая проверка админа
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Доступ запрещен');
        }
    }

    public function dashboard()
    {
        $this->checkAdmin();

        $products = Product::with('category')->get();
        $categories = Category::all();
        $orders = Order::with('user')->get();

        return view('admin.dashboard', compact('products', 'categories', 'orders'));
    }

    public function products()
    {
        $this->checkAdmin();

        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'country' => 'required|string',
            'year' => 'required|integer',
            'model' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Обработка загрузки изображения
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        Product::create($validated);

        return redirect()->route('admin.products')->with('success', 'Товар добавлен');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'country' => 'required|string',
            'year' => 'required|integer',
            'model' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            // Удаляем старое изображение
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Сохраняем новое изображение
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Товар обновлен');
    }

    public function destroyProduct(Product $product)
    {
        $this->checkAdmin();

        // Удаляем изображение
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Товар удален');
    }

    public function storeCategory(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'slug' => 'required|string|max:255|unique:categories'
        ]);

        Category::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Категория добавлена');
    }

    public function destroyCategory(Category $category)
    {
        $this->checkAdmin();

        $category->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Категория удалена');
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'status' => 'required|in:new,confirmed,cancelled',
            'cancelled_reason' => 'required_if:status,cancelled'
        ]);

        $order->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Статус заказа обновлен');
    }
}
