<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

        if (!$cart) {
            $cart = Cart::create(['user_id' => Auth::id()]);
        }

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $product = Product::find($request->product_id);

        // Проверка наличия
        $existingItem = $cart->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            if ($existingItem->quantity >= $product->stock) {
                return response()->json([
                    'success' => false,
                    'error' => 'Нельзя добавить больше товара, чем есть в наличии'
                ]);
            }
            $existingItem->increment('quantity');
        } else {
            if ($product->stock < 1) {
                return response()->json([
                    'success' => false,
                    'error' => 'Товара нет в наличии'
                ]);
            }
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = CartItem::with('product')->find($request->item_id);

        // Проверка владения корзиной
        if ($item->cart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'error' => 'Ошибка доступа']);
        }

        // Проверка наличия
        if ($request->quantity > $item->product->stock) {
            return response()->json([
                'success' => false,
                'error' => 'Нельзя добавить больше товара, чем есть в наличии'
            ]);
        }

        $item->update(['quantity' => $request->quantity]);

        return response()->json(['success' => true]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id'
        ]);

        $item = CartItem::find($request->item_id);

        if ($item->cart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'error' => 'Ошибка доступа']);
        }

        $item->delete();

        return response()->json(['success' => true]);
    }
}
