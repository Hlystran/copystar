<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copy Star - Копировальное оборудование</title>
    <script src="{{ asset('browser@4.js') }}"></script>
</head>
<body class="bg-teal-50">
    <!-- Навигация -->
    <nav class="bg-teal-600 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-20">

                <a href="{{ route('home') }}" class="flex items-center">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg border-2 border-teal-500">
                        <span class="text-teal-600 font-bold text-lg">CS</span>
                    </div>
                    <span class="ml-3 text-white text-xl font-bold">COPY STAR</span>
                </a>

                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('home') }}" class="text-white hover:text-teal-200 transition duration-300 font-semibold py-2 px-4 rounded-xl hover:bg-teal-500">Главная</a>
                    <a href="{{ route('about') }}" class="text-white hover:text-teal-200 transition duration-300 font-semibold py-2 px-4 rounded-xl hover:bg-teal-500">О нас</a>
                    <a href="{{ route('catalog') }}" class="text-white hover:text-teal-200 transition duration-300 font-semibold py-2 px-4 rounded-xl hover:bg-teal-500">Каталог</a>
                    <a href="{{ route('contacts') }}" class="text-white hover:text-teal-200 transition duration-300 font-semibold py-2 px-4 rounded-xl hover:bg-teal-500">Контакты</a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        @if(!Auth::user()->isAdmin())
                        <a href="{{ route('cart') }}" class="text-white hover:text-teal-200 transition duration-300 relative py-2 px-4 rounded-xl hover:bg-teal-500">
                            Корзина
                            @php
                                $cartCount = Auth::user()->cart ? Auth::user()->cart->total_items : 0;
                            @endphp
                            @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 text-xs flex items-center justify-center shadow-lg">
                                {{ $cartCount }}
                            </span>
                            @endif
                        </a>
                        <a href="{{ route('orders') }}" class="text-white hover:text-teal-200 transition duration-300 py-2 px-4 rounded-xl hover:bg-teal-500">
                            Мои заказы
                        </a>
                        @endif

                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-teal-200 transition duration-300 py-2 px-4 rounded-xl hover:bg-teal-500">
                            Админ-панель
                        </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-white hover:text-teal-200 transition duration-300 py-2 px-4 rounded-xl hover:bg-teal-500 cursor-pointer">
                                Выход
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-teal-200 transition duration-300 py-2 px-4 rounded-xl hover:bg-teal-500">Вход</a>
                        <a href="{{ route('register') }}" class="bg-white text-teal-600 px-6 py-2 rounded-xl font-bold hover:bg-teal-50 transition duration-300 shadow-lg border-2 border-teal-500">
                            Регистрация
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Контент -->
    <main>
        @yield('content')
    </main>

    <!-- Футер -->
    <footer class="bg-teal-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="text-center">
                <p>&copy; 2025 Copy Star. Все права защищены.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
