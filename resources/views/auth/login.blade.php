@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-teal-50 py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg p-8 border-2 border-teal-300">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Вход в аккаунт</h2>
            <p class="text-gray-600 mt-2">Войдите для управления заказами</p>
        </div>

        <form id="loginForm">
            <div class="space-y-4">
                <!-- Логин -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Логин</label>
                    <input type="text" name="login" required
                           class="w-full px-4 py-3 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-300"
                           placeholder="Введите ваш логин">
                    <div class="text-red-600 text-sm mt-1 hidden" id="loginError"></div>
                </div>

                <!-- Пароль -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Пароль</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 border-2 border-teal-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-300"
                           placeholder="Введите ваш пароль">
                    <div class="text-red-600 text-sm mt-1 hidden" id="passwordError"></div>
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-teal-600 text-white py-4 rounded-xl font-bold hover:bg-teal-700 transition duration-300 shadow-lg mt-6">
                Войти
            </button>
        </form>

        <div class="text-center mt-6">
            <p class="text-gray-600">
                Нет аккаунта?
                <a href="{{ route('register') }}" class="text-teal-600 hover:text-teal-700 font-semibold">
                    Зарегистрируйтесь
                </a>
            </p>
        </div>

        <!-- Демо-доступ -->
        <div class="mt-8 p-4 bg-teal-50 rounded-xl border border-teal-200">
            <h3 class="font-semibold text-teal-800 mb-2">Демо-доступ:</h3>
            <div class="text-sm text-gray-600 space-y-1">
                <p><strong>Админ:</strong> admin / admin11</p>
                <p><strong>Пользователь:</strong> ivan_petrov / password123</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Скрываем все ошибки
    document.querySelectorAll('[id$="Error"]').forEach(el => {
        el.classList.add('hidden');
    });

    const formData = new FormData(this);

    fetch('{{ route("login") }}', {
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
            successDiv.textContent = 'Успешный вход! Перенаправляем...';
            document.querySelector('form').prepend(successDiv);

            // Перенаправляем через 1 секунду
            setTimeout(() => {
                window.location.href = '{{ route("home") }}';
            }, 1000);
        } else {
            // Показываем ошибки
            for (const [field, errors] of Object.entries(data.errors)) {
                const errorElement = document.getElementById(field + 'Error');
                if (errorElement) {
                    errorElement.textContent = errors;
                    errorElement.classList.remove('hidden');
                }
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Произошла ошибка при входе');
    });
});
</script>
@endpush
@endsection
