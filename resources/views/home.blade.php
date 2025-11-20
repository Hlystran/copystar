@extends('layouts.app')

@section('content')
<div class="min-h-screen">
    <!-- Герой секция -->
    <section class="bg-gradient-to-br from-teal-600 to-teal-700 text-white py-24">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-6xl font-bold mb-6 leading-tight">COPY STAR</h1>
                    <p class="text-xl mb-8 opacity-90">Профессиональное копировальное оборудование для современного бизнеса</p>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="{{ route('catalog') }}" class="bg-white text-teal-600 px-8 py-4 rounded-xl text-lg font-bold hover:bg-teal-50 transition duration-300 shadow-2xl text-center">
                            В каталог
                        </a>
                        <a href="{{ route('about') }}" class="border-2 border-white text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-white/10 transition duration-300 text-center">
                            О компании
                        </a>
                    </div>
                </div>
                <div class="relative">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-teal-500">
                        <h3 class="text-2xl font-bold mb-4">Новинки</h3>
                        <div class="space-y-3">
                            @foreach($latestProducts->take(3) as $product)
                            <div class="flex items-center space-x-3 p-3 rounded-xl bg-white/5 hover:bg-white/10 transition duration-300">
                                <div class="w-12 h-12 bg-teal-500 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-sm">NEW</span>
                                </div>
                                <div>
                                    <p class="font-semibold">{{ $product->name }}</p>
                                    <p class="text-sm opacity-80">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- О компании -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <div class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl p-8 text-white shadow-2xl">
                        <h2 class="text-3xl font-bold mb-4">О компании</h2>
                        <p class="text-lg mb-6">Мы специализируемся на поставках современного копировального оборудования для бизнеса любого масштаба.</p>
                        <ul class="space-y-2">
                            <li class="flex items-center">
                                <span class="w-2 h-2 bg-white rounded-full mr-3"></span>
                                Профессиональное оборудование
                            </li>
                            <li class="flex items-center">
                                <span class="w-2 h-2 bg-white rounded-full mr-3"></span>
                                Техническая поддержка 24/7
                            </li>
                            <li class="flex items-center">
                                <span class="w-2 h-2 bg-white rounded-full mr-3"></span>
                                Гарантия качества
                            </li>
                            <li class="flex items-center">
                                <span class="w-2 h-2 bg-white rounded-full mr-3"></span>
                                Индивидуальный подход
                            </li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h2 class="text-4xl font-bold mb-6 text-gray-800">Наша миссия</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Мы предоставляем современное и надежное копировальное оборудование
                        для бизнеса любого масштаба. Наша цель - сделать вашу работу
                        эффективной и бесперебойной.
                    </p>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-teal-100 rounded-xl p-4 border-2 border-teal-300">
                            <h3 class="font-bold text-teal-600 text-xl">5+ лет</h3>
                            <p class="text-sm text-gray-600">на рынке</p>
                        </div>
                        <div class="bg-teal-100 rounded-xl p-4 border-2 border-teal-300">
                            <h3 class="font-bold text-teal-600 text-xl">1000+</h3>
                            <p class="text-sm text-gray-600">клиентов</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Новинки -->
    <section class="py-20 bg-teal-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Новинки компании</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($latestProducts as $product)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 border-2 border-teal-300">
                    <div class="relative">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover rounded-t-2xl">
                        <span class="absolute top-4 left-4 bg-teal-600 text-white px-3 py-1 rounded-lg text-sm font-bold">
                            Новинка
                        </span>
                    </div>
                    <div class="p-6">
                        <h3 class="font-semibold text-xl mb-2 text-gray-800">{{ $product->name }}</h3>
                        <p class="text-teal-600 font-bold text-2xl mb-4">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
                        <div class="flex space-x-2">
                            <a href="{{ route('product', $product->id) }}" class="flex-1 bg-teal-600 text-white px-4 py-2 rounded-lg text-center font-bold hover:bg-teal-700 transition duration-300">
                                Подробнее
                            </a>
                            @auth
                                @if(!Auth::user()->isAdmin())
                                <button onclick="addToCart({{ $product->id }})" class="bg-teal-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-teal-600 transition duration-300">
                                    +
                                </button>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Преимущества -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Наши преимущества</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-teal-500 to-teal-600 text-white rounded-2xl p-8 text-center shadow-2xl">
                    <div class="text-4xl mb-4">🚀</div>
                    <h3 class="text-xl font-bold mb-3">Современные технологии</h3>
                    <p class="opacity-90">Новейшее оборудование от ведущих производителей</p>
                </div>

                <div class="bg-gradient-to-br from-teal-400 to-teal-500 text-white rounded-2xl p-8 text-center shadow-2xl">
                    <div class="text-4xl mb-4">🔧</div>
                    <h3 class="text-xl font-bold mb-3">Техническая поддержка</h3>
                    <p class="opacity-90">Профессиональный сервис и консультации</p>
                </div>

                <div class="bg-gradient-to-br from-teal-600 to-teal-700 text-white rounded-2xl p-8 text-center shadow-2xl">
                    <div class="text-4xl mb-4">💎</div>
                    <h3 class="text-xl font-bold mb-3">Гарантия качества</h3>
                    <p class="opacity-90">Гарантия на все оборудование до 3 лет</p>
                </div>
            </div>
        </div>
    </section>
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
