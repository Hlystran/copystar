@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8">
    <div class="max-w-6xl mx-auto px-4">
        <div class="bg-gradient-to-r from-teal-600 to-teal-700 rounded-2xl p-8 mb-8 text-white shadow-2xl">
            <h1 class="text-4xl font-bold mb-4">Где нас найти?</h1>
            <p class="text-xl opacity-90">Свяжитесь с нами любым удобным способом</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Контактная информация -->
            <div class="bg-white rounded-2xl p-8 border-2 border-teal-300 shadow-lg">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">Контактные данные</h2>

                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="bg-teal-100 p-3 rounded-xl mr-4 border-2 border-teal-300">
                            <span class="text-teal-600 text-xl">📍</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg text-gray-800">Адрес</h3>
                            <p class="text-gray-600">г. Москва, ул. Примерная, д. 123</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-teal-100 p-3 rounded-xl mr-4 border-2 border-teal-300">
                            <span class="text-teal-600 text-xl">📞</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg text-gray-800">Телефон</h3>
                            <p class="text-gray-600">+7 (495) 123-45-67</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-teal-100 p-3 rounded-xl mr-4 border-2 border-teal-300">
                            <span class="text-teal-600 text-xl">✉️</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg text-gray-800">Email</h3>
                            <p class="text-gray-600">info@copy-star.ru</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-teal-100 p-3 rounded-xl mr-4 border-2 border-teal-300">
                            <span class="text-teal-600 text-xl">🕒</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg text-gray-800">Время работы</h3>
                            <p class="text-gray-600">Пн-Пт: 9:00-18:00<br>Сб-Вс: 10:00-16:00</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Карта -->
            <div class="bg-white rounded-2xl p-8 border-2 border-teal-300 shadow-lg">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">Мы на карте</h2>
                <div class="bg-gradient-to-br from-teal-400 to-teal-500 rounded-xl h-96 flex items-center justify-center text-white shadow-lg">
                    <div class="text-center">
                        <div class="text-4xl mb-4">🗺️</div>
                        <p class="text-xl font-semibold">Интерактивная карта</p>
                        <p class="text-sm opacity-90 mt-2">(здесь будет подключена карта Яндекс.Карты или Google Maps)</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Дополнительная информация -->
        <div class="mt-8 bg-white rounded-2xl p-8 border-2 border-teal-300 shadow-lg">
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">Как добраться</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center bg-teal-50 rounded-xl p-6 border-2 border-teal-300">
                    <div class="text-3xl mb-2">🚇</div>
                    <h3 class="font-semibold mb-2 text-teal-600">Метро</h3>
                    <p class="text-gray-600">Станция "Примерная"<br>5 минут пешком</p>
                </div>
                <div class="text-center bg-teal-50 rounded-xl p-6 border-2 border-teal-300">
                    <div class="text-3xl mb-2">🚌</div>
                    <h3 class="font-semibold mb-2 text-teal-600">Автобус</h3>
                    <p class="text-gray-600">Остановка "Улица Примерная"<br>Автобусы №123, 456</p>
                </div>
                <div class="text-center bg-teal-50 rounded-xl p-6 border-2 border-teal-300">
                    <div class="text-3xl mb-2">🚗</div>
                    <h3 class="font-semibold mb-2 text-teal-600">Автомобиль</h3>
                    <p class="text-gray-600">Бесплатная парковка<br>на территории</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
