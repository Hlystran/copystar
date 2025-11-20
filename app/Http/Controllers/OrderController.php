<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста');
        }

        return view('orders.create', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

        // Проверка пароля
        if (!Hash::check($request->password, Auth::user()->password)) {
            return response()->json([
                'success' => false,
                'error' => 'Неверный пароль'
            ]);
        }

        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

        // Создание заказа
        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $cart->total,
            'status' => 'new'
        ]);

        // Создание позиций заказа
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price
            ]);

            // Обновление остатков
            $item->product->decrement('stock', $item->quantity);
        }

        // Очистка корзины
        $cart->items()->delete();

        return response()->json([
            'success' => true,
            'order_id' => $order->id
        ]);
    }

    public function destroy(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Ошибка доступа');
        }

        if ($order->status !== 'new') {
            return redirect()->back()->with('error', 'Можно удалять только новые заказы');
        }

        // Возврат товаров на склад
        foreach ($order->items as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        $order->delete();

        return redirect()->route('orders')->with('success', 'Заказ удален');
    }
}
