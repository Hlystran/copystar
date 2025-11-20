@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Оформление заказа</h1>

    <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-teal-300 mb-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Товары в заказе</h2>
        @foreach($cart->items as $item)
        <div class="flex items-center border-b border-teal-200 py-4">
            <img src="{{ asset('storage/' . $item->product->image) }}"
                 alt="{{ $item->product->name }}"
                 class="w-16 h-16 object-cover rounded-xl border-2 border-teal-200">

            <div class="ml-4 flex-1">
                <h3 class="font-semibold text-gray-800">{{ $item->product->name }}</h3>
                <p class="text-teal-600 font-bold">{{ number_format($item->product->price, 0, ',', ' ') }} ₽ x {{ $item->quantity }}</p>
            </div>

            <div class="text-lg font-bold text-teal-600">
                {{ number_format($item->subtotal, 0, ',', ' ') }} ₽
            </div>
        </div>
        @endforeach

        <div class="mt-4 flex justify-between items-center pt-4 border-t border-teal-200">
            <span class="text-xl font-bold text-gray-800">Итого:</span>
            <span class="text-xl font-bold text-teal-600">{{ number_format($cart->total, 0, ',', ' ') }} ₽</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-teal-300">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Подтверждение заказа</h2>
        <p class="text-gray-600 mb-4">Для подтверждения заказа введите ваш пароль:</p>

        <form id="orderForm">
            <div class="mb-4">
                <label for="password" class="block text-gray-700 font-medium mb-2">Пароль</label>
                <input type="password" id="password" name="password"
                       class="w-full px-4 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       required>
                <div id="passwordError" class="text-red-600 text-sm mt-1 hidden"></div>
            </div>

            <button type="submit"
                    class="w-full bg-teal-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-teal-700 transition duration-300 shadow-lg">
                Подтвердить заказ
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('orderForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const password = document.getElementById('password').value;
    const errorDiv = document.getElementById('passwordError');

    fetch('{{ route("order.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ password: password })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '{{ route("orders") }}?success=' + data.order_id;
        } else {
            errorDiv.textContent = data.error;
            errorDiv.classList.remove('hidden');
        }
    });
});
</script>
@endpush
@endsection
