@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 polygon-card p-8 mb-8 text-white">
        <h1 class="text-4xl font-bold mb-4">Каталог оборудования</h1>
        <p class="text-xl opacity-90">Широкий выбор копировальной техники для вашего бизнеса</p>
    </div>

    <!-- Фильтры и сортировка -->
    <div class="bg-white polygon-card p-6 mb-8 border-2 border-blue-200 shadow-lg">
        <div class="flex flex-col md:flex-row gap-4 justify-between items-center">
            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Категория</label>
                    <select id="categoryFilter" class="w-full md:w-64 border-2 border-gray-300 polygon-btn px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Все категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Сортировка</label>
                    <select id="sortSelect" class="w-full md:w-64 border-2 border-gray-300 polygon-btn px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>По новизне</option>
                        <option value="year" {{ request('sort') == 'year' ? 'selected' : '' }}>По году производства</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>По наименованию</option>
                        <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>По цене</option>
                    </select>
                </div>
            </div>

            <div class="text-gray-700 font-semibold">
                Найдено товаров: <span class="text-blue-600">{{ $products->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Товары -->
    @if($products->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div class="bg-white polygon-card border-2 border-blue-200 hover:border-blue-400 transition duration-300 hover:shadow-2xl transform hover:-translate-y-2">
            <div class="relative">
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="w-full h-48 object-cover">
                @if($product->stock > 0)
                <span class="absolute top-3 right-3 bg-green-500 text-white px-3 py-1 polygon-btn text-xs font-bold shadow-lg">
                    В наличии
                </span>
                @else
                <span class="absolute top-3 right-3 bg-red-500 text-white px-3 py-1 polygon-btn text-xs font-bold shadow-lg">
                    Нет в наличии
                </span>
                @endif
            </div>

            <div class="p-4">
                <div class="mb-2">
                    <span class="text-xs text-blue-600 font-semibold bg-blue-100 px-2 py-1 polygon-btn">
                        {{ $product->category->name }}
                    </span>
                </div>

                <h3 class="font-semibold text-lg mb-2 text-gray-800 hover:text-blue-600 transition duration-300">
                    <a href="{{ route('product', $product->id) }}">{{ $product->name }}</a>
                </h3>

                <div class="mb-3">
                    <p class="text-gray-600 text-sm mb-1">Модель: {{ $product->model }}</p>
                    <p class="text-gray-600 text-sm">Год: {{ $product->year }}</p>
                </div>

                <div class="flex justify-between items-center mb-3">
                    <p class="text-blue-600 font-bold text-xl">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
                    <p class="text-gray-500 text-sm">Остаток: {{ $product->stock }} шт.</p>
                </div>

                <div class="space-y-2">
                    <a href="{{ route('product', $product->id) }}"
                       class="block w-full bg-blue-600 text-white px-4 py-2 polygon-btn text-center font-bold hover:bg-blue-700 transition duration-300">
                        Подробнее
                    </a>

                    @auth
                        @if(!Auth::user()->isAdmin() && $product->stock > 0)
                        <button onclick="addToCart({{ $product->id }})"
                                class="w-full bg-green-600 text-white px-4 py-2 polygon-btn font-bold hover:bg-green-700 transition duration-300">
                            В корзину
                        </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full bg-gray-600 text-white px-4 py-2 polygon-btn text-center font-bold hover:bg-gray-700 transition duration-300">
                            Войдите для покупки
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white polygon-card p-8 text-center border-2 border-blue-200">
        <div class="text-6xl mb-4">😔</div>
        <p class="text-xl text-gray-600 mb-4">Товары не найдены</p>
        <p class="text-gray-500 mb-6">Попробуйте изменить параметры фильтрации</p>
        <button onclick="resetFilters()"
                class="bg-blue-600 text-white px-6 py-3 polygon-btn font-bold hover:bg-blue-700 transition duration-300">
            Сбросить фильтры
        </button>
    </div>
    @endif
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
            showNotification('Товар добавлен в корзину', 'success');
            updateCartCounter();
        } else {
            showNotification(data.error, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Произошла ошибка при добавлении товара в корзину', 'error');
    });
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 p-4 polygon-btn shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    notification.textContent = message;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function updateCartCounter() {
    setTimeout(() => {
        location.reload();
    }, 1000);
}

document.getElementById('categoryFilter').addEventListener('change', applyFilters);
document.getElementById('sortSelect').addEventListener('change', applyFilters);

function applyFilters() {
    const category = document.getElementById('categoryFilter').value;
    const sort = document.getElementById('sortSelect').value;

    const params = new URLSearchParams();

    if (category) params.append('category', category);
    if (sort && sort !== 'newest') params.append('sort', sort);

    const queryString = params.toString();
    const url = queryString ? '{{ route("catalog") }}?' + queryString : '{{ route("catalog") }}';

    window.location.href = url;
}

function resetFilters() {
    window.location.href = '{{ route("catalog") }}';
}

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category');
    const sort = urlParams.get('sort');

    if (category) {
        document.getElementById('categoryFilter').value = category;
    }
    if (sort) {
        document.getElementById('sortSelect').value = sort;
    }
});
</script>
@endpush
@endsection
