@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-teal-300">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
            <!-- Изображение товара -->
            <div>
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="w-full h-96 object-cover rounded-2xl shadow-lg border-2 border-teal-200">
            </div>

            <!-- Информация о товаре -->
            <div>
                <h1 class="text-3xl font-bold mb-4 text-gray-800">{{ $product->name }}</h1>
                <p class="text-2xl font-bold text-teal-600 mb-6">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>

                <!-- Характеристики -->
                <div class="mb-6">
                    <h2 class="text-xl font-semibold mb-3 text-gray-800">Характеристики</h2>
                    <div class="space-y-2 bg-teal-50 rounded-xl p-4 border-2 border-teal-200">
                        <div class="flex justify-between border-b border-teal-200 pb-2">
                            <span class="text-gray-600">Категория:</span>
                            <span class="font-semibold text-teal-600">{{ $product->category->name }}</span>
                        </div>
                        <div class="flex justify-between border-b border-teal-200 pb-2">
                            <span class="text-gray-600">Страна-производитель:</span>
                            <span class="font-semibold text-teal-600">{{ $product->country }}</span>
                        </div>
                        <div class="flex justify-between border-b border-teal-200 pb-2">
                            <span class="text-gray-600">Год выпуска:</span>
                            <span class="font-semibold text-teal-600">{{ $product->year }}</span>
                        </div>
                        <div class="flex justify-between border-b border-teal-200 pb-2">
                            <span class="text-gray-600">Модель:</span>
                            <span class="font-semibold text-teal-600">{{ $product->model }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Наличие:</span>
                            <span class="font-semibold {{ $product->stock > 0 ? 'text-teal-600' : 'text-red-600' }}">
                                {{ $product->stock > 0 ? 'В наличии (' . $product->stock . ' шт.)' : 'Нет в наличии' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Описание -->
                @if($product->description)
                <div class="mb-6">
                    <h2 class="text-xl font-semibold mb-3 text-gray-800">Описание</h2>
                    <p class="text-gray-700 bg-teal-50 rounded-xl p-4 border-2 border-teal-200">{{ $product->description }}</p>
                </div>
                @endif

                <!-- Кнопки действий -->
                <div class="space-y-3">
                    @auth
                        @if(!Auth::user()->isAdmin())
                            @if($product->stock > 0)
                            <button onclick="addToCart({{ $product->id }})"
                                    class="w-full bg-teal-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-teal-700 transition duration-300 shadow-lg hover:shadow-xl">
                                Добавить в корзину
                            </button>
                            @else
                            <button disabled
                                    class="w-full bg-gray-400 text-white px-6 py-3 rounded-xl font-bold cursor-not-allowed">
                                Нет в наличии
                            </button>
                            @endif
                        @endif
                    @else
                    <a href="{{ route('login') }}"
                       class="block w-full bg-teal-600 text-white px-6 py-3 rounded-xl text-center font-bold hover:bg-teal-700 transition duration-300 shadow-lg hover:shadow-xl">
                        Войдите для покупки
                    </a>
                    @endauth

                    <a href="{{ route('catalog') }}"
                       class="block w-full bg-gray-600 text-white px-6 py-3 rounded-xl text-center font-bold hover:bg-gray-700 transition duration-300 shadow-lg hover:shadow-xl">
                        Назад в каталог
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function addToCart(productId) {
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Товар добавлен в корзину');
            location.reload();
        } else {
            alert(data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Произошла ошибка при добавлении товара в корзину');
    });
}
</script>
@endpush
@endsection
