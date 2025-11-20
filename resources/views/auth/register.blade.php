@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-teal-50 py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg p-8 border-2 border-teal-300">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Регистрация</h2>
            <p class="text-gray-600 mt-2">Создайте аккаунт для совершения покупок</p>
        </div>

        <form id="registerForm">
            <div class="space-y-4">
                <!-- Имя -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Имя *</label>
                    <input type="text" name="name" required
                           class="w-full px-4 py-3 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-300"
                           placeholder="Введите ваше имя">
                    <div class="text-red-600 text-sm mt-1 hidden" id="nameError"></div>
                </div>

                <!-- Фамилия -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Фамилия *</label>
                    <input type="text" name="surname" required
                           class="w-full px-4 py-3 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-300"
                           placeholder="Введите вашу фамилию">
                    <div class="text-red-600 text-sm mt-1 hidden" id="surnameError"></div>
                </div>

                <!-- Отчество -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Отчество</label>
                    <input type="text" name="patronymic"
                           class="w-full px-4 py-3 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-300"
                           placeholder="Введите ваше отчество (необязательно)">
                    <div class="text-red-600 text-sm mt-1 hidden" id="patronymicError"></div>
                </div>

                <!-- Логин -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Логин *</label>
                    <input type="text" name="login" required
                           class="w-full px-4 py-3 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-300"
                           placeholder="Придумайте логин">
                    <div class="text-red-600 text-sm mt-1 hidden" id="loginError"></div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Email *</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-3 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-300"
                           placeholder="example@mail.ru">
                    <div class="text-red-600 text-sm mt-1 hidden" id="emailError"></div>
                </div>

                <!-- Пароль -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Пароль *</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-300"
                           placeholder="Не менее 6 символов">
                    <div class="text-red-600 text-sm mt-1 hidden" id="passwordError"></div>
                </div>

                <!-- Повтор пароля -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Повторите пароль *</label>
                    <input type="password" name="password_repeat" required
                           class="w-full px-4 py-3 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-300"
                           placeholder="Повторите ваш пароль">
                    <div class="text-red-600 text-sm mt-1 hidden" id="password_repeatError"></div>
                </div>

                <!-- Согласие с правилами -->
                <div class="flex items-start space-x-3 bg-teal-50 p-4 rounded-xl border border-teal-200">
                    <input type="checkbox" name="rules" id="rules" required
                           class="w-5 h-5 text-teal-600 border-teal-300 rounded focus:ring-teal-500 mt-1">
                    <label for="rules" class="text-gray-700 text-sm">
                        Я соглашаюсь с <a href="#" class="text-teal-600 hover:text-teal-700 font-semibold">правилами регистрации</a>
                        и <a href="#" class="text-teal-600 hover:text-teal-700 font-semibold">политикой конфиденциальности</a> *
                    </label>
                </div>
                <div class="text-red-600 text-sm mt-1 hidden" id="rulesError"></div>
            </div>

            <button type="submit"
                    class="w-full bg-teal-600 text-white py-4 rounded-xl font-bold hover:bg-teal-700 transition duration-300 shadow-lg mt-6">
                Зарегистрироваться
            </button>
        </form>

        <div class="text-center mt-6">
            <p class="text-gray-600">
                Уже есть аккаунт?
                <a href="{{ route('login') }}" class="text-teal-600 hover:text-teal-700 font-semibold">
                    Войдите
                </a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Скрываем все ошибки
    document.querySelectorAll('[id$="Error"]').forEach(el => {
        el.classList.add('hidden');
    });

    const formData = new FormData(this);

    fetch('{{ route("register") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Показываем успешное сообщение
            const successDiv = document.createElement('div');
            successDiv.className = 'bg-teal-100 border border-teal-400 text-teal-700 px-4 py-3 rounded-xl mb-4';
            successDiv.textContent = data.message;
            document.querySelector('form').prepend(successDiv);

            // Перенаправляем через 2 секунды
            setTimeout(() => {
                window.location.href = '{{ route("login") }}';
            }, 2000);
        } else {
            // Показываем ошибки
            for (const [field, errors] of Object.entries(data.errors)) {
                const errorElement = document.getElementById(field + 'Error');
                if (errorElement) {
                    errorElement.textContent = errors[0];
                    errorElement.classList.remove('hidden');
                }
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Произошла ошибка при регистрации');
    });
});
</script>
@endpush
@endsection
