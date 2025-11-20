@extends('layouts.app')

@section('content')
<div class="min-h-screen">
    <!-- Герой секция -->
    <section class="bg-gradient-to-br from-teal-600 to-teal-700 text-white py-24">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-6">О компании Copy Star</h1>
            <p class="text-xl mb-8 opacity-90">Ваш надежный партнер в мире копировального оборудования</p>
        </div>
    </section>

    <!-- О компании -->
    <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <h2 class="text-4xl font-bold mb-6 text-gray-800">Наша история</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Copy Star была основана в 2018 году с целью предоставления качественного
                        копировального оборудования для российского рынка. За годы работы мы
                        заслужили доверие тысяч клиентов по всей стране.
                    </p>
                    <p class="text-lg text-gray-600">
                        Мы сотрудничаем с ведущими мировыми производителями и предлагаем
                        только проверенное и надежное оборудование.
                    </p>
                </div>
                <div class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl p-8 text-white shadow-2xl">
                    <h3 class="text-2xl font-bold mb-4">Наши достижения</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center bg-white/10 rounded-xl p-4">
                            <div class="text-3xl font-bold mb-2">5+</div>
                            <div class="text-sm">лет на рынке</div>
                        </div>
                        <div class="text-center bg-white/10 rounded-xl p-4">
                            <div class="text-3xl font-bold mb-2">1000+</div>
                            <div class="text-sm">довольных клиентов</div>
                        </div>
                        <div class="text-center bg-white/10 rounded-xl p-4">
                            <div class="text-3xl font-bold mb-2">50+</div>
                            <div class="text-sm">брендов</div>
                        </div>
                        <div class="text-center bg-white/10 rounded-xl p-4">
                            <div class="text-3xl font-bold mb-2">24/7</div>
                            <div class="text-sm">поддержка</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ценности -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-teal-50 rounded-2xl p-6 border-2 border-teal-300">
                    <h3 class="text-xl font-bold mb-3 text-teal-600">Качество</h3>
                    <p class="text-gray-600">Мы тщательно отбираем оборудование, чтобы гарантировать его надежность и долговечность.</p>
                </div>
                <div class="bg-teal-50 rounded-2xl p-6 border-2 border-teal-300">
                    <h3 class="text-xl font-bold mb-3 text-teal-600">Поддержка</h3>
                    <p class="text-gray-600">Наша техническая поддержка всегда готова помочь в решении любых вопросов.</p>
                </div>
                <div class="bg-teal-50 rounded-2xl p-6 border-2 border-teal-300">
                    <h3 class="text-xl font-bold mb-3 text-teal-600">Инновации</h3>
                    <p class="text-gray-600">Мы следим за новейшими технологиями и предлагаем современные решения.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Команда -->
    <section class="py-20 bg-teal-100">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Наша команда</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl p-6 text-center border-2 border-teal-300 shadow-lg">
                    <div class="w-20 h-20 bg-teal-600 rounded-2xl mx-auto mb-4 flex items-center justify-center text-white font-bold text-xl">
                        CS
                    </div>
                    <h3 class="text-xl font-bold mb-2">Алексей Петров</h3>
                    <p class="text-teal-600 mb-2">Технический директор</p>
                    <p class="text-gray-600">15 лет опыта в области копировальной техники</p>
                </div>
                <div class="bg-white rounded-2xl p-6 text-center border-2 border-teal-300 shadow-lg">
                    <div class="w-20 h-20 bg-teal-600 rounded-2xl mx-auto mb-4 flex items-center justify-center text-white font-bold text-xl">
                        CS
                    </div>
                    <h3 class="text-xl font-bold mb-2">Мария Иванова</h3>
                    <p class="text-teal-600 mb-2">Менеджер по продажам</p>
                    <p class="text-gray-600">Специалист по подбору оборудования</p>
                </div>
                <div class="bg-white rounded-2xl p-6 text-center border-2 border-teal-300 shadow-lg">
                    <div class="w-20 h-20 bg-teal-600 rounded-2xl mx-auto mb-4 flex items-center justify-center text-white font-bold text-xl">
                        CS
                    </div>
                    <h3 class="text-xl font-bold mb-2">Дмитрий Сидоров</h3>
                    <p class="text-teal-600 mb-2">Технический специалист</p>
                    <p class="text-gray-600">Сервисное обслуживание и ремонт</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
