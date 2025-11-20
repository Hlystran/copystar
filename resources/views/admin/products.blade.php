@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Управление товарами</h1>

    @if(!Auth::check() || !Auth::user()->isAdmin())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4">
            Доступ запрещен. Только администраторы могут просматривать эту страницу.
        </div>
    @else
    <!-- Форма добавления товара -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-teal-300 mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Добавить новый товар</h2>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Название товара *</label>
                    <input type="text" name="name" required
                           class="w-full px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Цена *</label>
                    <input type="number" name="price" step="0.01" required
                           class="w-full px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Категория *</label>
                    <select name="category_id" required class="w-full px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Год выпуска *</label>
                    <input type="number" name="year" required
                           class="w-full px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Модель *</label>
                    <input type="text" name="model" required
                           class="w-full px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Страна-производитель *</label>
                    <input type="text" name="country" required
                           class="w-full px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Количество на складе *</label>
                    <input type="number" name="stock" required
                           class="w-full px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Изображение товара *</label>
                    <input type="file" name="image" accept="image/*" required
                           class="w-full px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <p class="text-sm text-gray-500 mt-1">Форматы: JPEG, PNG, JPG, GIF. Макс. размер: 2MB</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-gray-700 mb-2 font-semibold">Описание</label>
                    <textarea name="description" rows="3"
                              class="w-full px-3 py-2 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
                </div>
            </div>
            <button type="submit"
                    class="mt-4 bg-teal-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-teal-700 transition duration-300 shadow-lg">
                Добавить товар
            </button>
        </form>
    </div>

    <!-- Список товаров -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-teal-300">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Список товаров ({{ $products->count() }})</h2>

        @if($products->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-teal-300">
                        <th class="text-left py-3 text-gray-800 font-semibold">Изображение</th>
                        <th class="text-left py-3 text-gray-800 font-semibold">Название</th>
                        <th class="text-left py-3 text-gray-800 font-semibold">Цена</th>
                        <th class="text-left py-3 text-gray-800 font-semibold">Наличие</th>
                        <th class="text-left py-3 text-gray-800 font-semibold">Категория</th>
                        <th class="text-left py-3 text-gray-800 font-semibold">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="border-b border-teal-200 hover:bg-teal-50 transition duration-300">
                        <td class="py-3">
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-16 h-16 object-cover rounded-xl border-2 border-teal-300">
                        </td>
                        <td class="py-3 text-gray-800 font-medium">{{ $product->name }}</td>
                        <td class="py-3 text-teal-600 font-bold">{{ number_format($product->price, 0, ',', ' ') }} ₽</td>
                        <td class="py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $product->stock }} шт.
                            </span>
                        </td>
                        <td class="py-3 text-gray-600">{{ $product->category->name }}</td>
                        <td class="py-3">
                            <div class="flex space-x-2">
                                <a href="{{ route('product', $product->id) }}"
                                   class="text-teal-600 hover:text-teal-800 font-semibold text-sm transition duration-300">
                                    Просмотр
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-semibold text-sm transition duration-300"
                                            onclick="return confirm('Удалить товар? Это действие нельзя отменить.')">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8">
            <div class="text-6xl mb-4">📦</div>
            <p class="text-xl text-gray-600 mb-4">Товаров пока нет</p>
            <p class="text-gray-500">Добавьте первый товар используя форму выше</p>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
