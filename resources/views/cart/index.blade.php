@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Корзина</h1>

    @if($cart->items->count() > 0)
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-teal-300">
        <div class="p-6">
            @foreach($cart->items as $item)
            <div class="flex items-center border-b border-teal-200 pb-4 mb-4">
                <img src="{{ asset('storage/' . $item->product->image) }}"
                     alt="{{ $item->product->name }}"
                     class="w-20 h-20 object-cover rounded-xl border-2 border-teal-200">

                <div class="ml-4 flex-1">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $item->product->name }}</h3>
                    <p class="text-teal-600 font-bold">{{ number_format($item->product->price, 0, ',', ' ') }} ₽</p>
                </div>

                <div class="flex items-center space-x-3">
                    <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                            class="bg-teal-100 text-teal-600 w-8 h-8 rounded-lg flex items-center justify-center hover:bg-teal-200 transition duration-300 font-bold"
                            {{ $item->quantity <= 1 ? 'disabled' : '' }}>-</button>

                    <span class="mx-2 font-semibold text-gray-700" id="quantity-{{ $item->id }}">{{ $item->quantity }}</span>

                    <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                            class="bg-teal-100 text-teal-600 w-8 h-8 rounded-lg flex items-center justify-center hover:bg-teal-200 transition duration-300 font-bold"
                            {{ $item->quantity >= $item->product->stock ? 'disabled' : '' }}>+</button>
                </div>

                <div class="ml-4 text-right">
                    <p class="text-lg font-bold text-teal-600">{{ number_format($item->quantity * $item->product->price, 0, ',', ' ') }} ₽</p>
                </div>

                <button onclick="removeItem({{ $item->id }})"
                        class="ml-4 text-red-500 hover:text-red-700 transition duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            @endforeach

            <div class="mt-6 flex justify-between items-center pt-4 border-t border-teal-200">
                <div>
                    <p class="text-xl font-bold text-gray-800">Итого: {{ number_format($cart->total, 0, ',', ' ') }} ₽</p>
                </div>
                <a href="{{ route('order.create') }}"
                   class="bg-teal-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-teal-700 transition duration-300 shadow-lg">
                    Оформить заказ
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center border-2 border-teal-300">
        <div class="text-6xl mb-4">🛒</div>
        <p class="text-xl text-gray-600 mb-4">Ваша корзина пуста</p>
        <a href="{{ route('catalog') }}"
           class="bg-teal-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-teal-700 transition duration-300 shadow-lg inline-block">
            Перейти в каталог
        </a>
    </div>
    @endif
</div>

@push('scripts')
<script>
function updateQuantity(itemId, newQuantity) {
    if (newQuantity < 1) return;

    fetch('{{ route("cart.update") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            item_id: itemId,
            quantity: newQuantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('quantity-' + itemId).textContent = newQuantity;
            location.reload();
        } else {
            alert(data.error);
        }
    });
}

function removeItem(itemId) {
    if (!confirm('Удалить товар из корзины?')) return;

    fetch('{{ route("cart.remove") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ item_id: itemId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error);
        }
    });
}
</script>
@endpush
@endsection
