@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Мои заказы</h1>

    @if(session('success'))
    <div class="bg-teal-100 border border-teal-400 text-teal-700 px-4 py-3 rounded-xl mb-4">
        Заказ успешно оформлен!
    </div>
    @endif

    @if($orders->count() > 0)
    <div class="space-y-6">
        @foreach($orders as $order)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-teal-300">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Заказ #{{ $order->id }}</h2>
                        <p class="text-gray-600 text-sm">от {{ $order->created_at->format('d.m.Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                            @if($order->status == 'new') bg-yellow-100 text-yellow-800
                            @elseif($order->status == 'confirmed') bg-teal-100 text-teal-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $order->status_text }}
                        </span>
                        <p class="text-lg font-bold mt-2 text-teal-600">{{ number_format($order->total, 0, ',', ' ') }} ₽</p>
                    </div>
                </div>

                <div class="border-t border-teal-200 pt-4">
                    <h3 class="font-semibold mb-3 text-gray-800">Товары:</h3>
                    @foreach($order->items as $item)
                    <div class="flex justify-between items-center py-2">
                        <div class="flex items-center">
                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                 alt="{{ $item->product->name }}"
                                 class="w-10 h-10 object-cover rounded-lg border border-teal-200">
                            <span class="ml-3 text-gray-700">{{ $item->product->name }} x {{ $item->quantity }}</span>
                        </div>
                        <span class="font-semibold text-teal-600">{{ number_format($item->subtotal, 0, ',', ' ') }} ₽</span>
                    </div>
                    @endforeach
                </div>

                @if($order->status == 'new')
                <div class="mt-4 flex justify-end">
                    <form action="{{ route('order.destroy', $order) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 text-white px-4 py-2 rounded-xl font-bold hover:bg-red-600 transition duration-300 shadow-lg"
                                onclick="return confirm('Вы уверены, что хотите удалить заказ?')">
                            Удалить заказ
                        </button>
                    </form>
                </div>
                @endif

                @if($order->status == 'cancelled' && $order->cancelled_reason)
                <div class="mt-4 p-3 bg-red-50 rounded-xl border border-red-200">
                    <strong class="text-red-800">Причина отмены:</strong>
                    <span class="text-red-700">{{ $order->cancelled_reason }}</span>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center border-2 border-teal-300">
        <div class="text-6xl mb-4">📦</div>
        <p class="text-xl text-gray-600 mb-4">У вас еще нет заказов</p>
        <a href="{{ route('catalog') }}"
           class="bg-teal-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-teal-700 transition duration-300 shadow-lg inline-block">
            Перейти в каталог
        </a>
    </div>
    @endif
</div>
@endsection
