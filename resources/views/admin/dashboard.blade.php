@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Админ-панель Copy Star</h1>

    @if(!Auth::check() || !Auth::user()->isAdmin())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4">
            Доступ запрещен. Только администраторы могут просматривать эту страницу.
        </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-lg border-2 border-teal-300">
            <h3 class="text-lg font-semibold mb-2 text-gray-800">Всего товаров</h3>
            <p class="text-3xl font-bold text-teal-600">{{ $products->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg border-2 border-teal-300">
            <h3 class="text-lg font-semibold mb-2 text-gray-800">Всего заказов</h3>
            <p class="text-3xl font-bold text-teal-600">{{ $orders->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg border-2 border-teal-300">
            <h3 class="text-lg font-semibold mb-2 text-gray-800">Категории</h3>
            <p class="text-3xl font-bold text-teal-600">{{ $categories->count() }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-teal-300 mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Быстрые действия</h2>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('admin.products') }}" class="bg-teal-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-teal-700 transition duration-300 shadow-lg">
                Управление товарами
            </a>
            <a href="{{ route('catalog') }}" class="bg-teal-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-teal-600 transition duration-300 shadow-lg">
                Просмотр каталога
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Последние заказы -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-teal-300">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Последние заказы</h2>
            @if($orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders->take(5) as $order)
                    <div class="border border-teal-200 rounded-xl p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-gray-800">Заказ #{{ $order->id }}</p>
                                <p class="text-sm text-gray-600">{{ $order->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $order->created_at->format('d.m.Y H:i') }}</p>
                            </div>
                            <span class="px-2 py-1 rounded text-xs
                                @if($order->status == 'new') bg-yellow-100 text-yellow-800
                                @elseif($order->status == 'confirmed') bg-teal-100 text-teal-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">Заказов пока нет</p>
            @endif
        </div>

        <!-- Управление категориями -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-teal-300">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Управление категориями</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="flex space-x-2">
                    <input type="text" name="name" placeholder="Название категории"
                           class="flex-1 px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500"
                           required>
                    <input type="text" name="slug" placeholder="Slug"
                           class="flex-1 px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500"
                           required>
                    <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded-xl font-bold hover:bg-teal-700 transition duration-300">Добавить</button>
                </div>
            </form>
            <div class="space-y-2">
                @foreach($categories as $category)
                <div class="flex justify-between items-center border-b border-teal-200 py-2">
                    <span class="text-gray-700">{{ $category->name }}</span>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 transition duration-300"
                                onclick="return confirm('Удалить категорию?')">Удалить</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
