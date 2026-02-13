<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Language School')</title>
    <meta name="description" content="@yield('description', 'Современная языковая школа — английский, немецкий, испанский и другие языки')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50">
    <!-- Навигация -->
    <nav class="bg-white shadow-md fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="/" class="text-2xl font-bold text-indigo-600">Lingua</a>
                <div class="hidden md:flex space-x-10">
                    <a href="/" class="text-gray-700 hover:text-indigo-600 transition">Главная</a>
                    <a href="/about" class="text-gray-700 hover:text-indigo-600 transition">О нас</a>
                    <a href="/courses" class="text-gray-700 hover:text-indigo-600 transition">Курсы</a>
                    <a href="/teachers" class="text-gray-700 hover:text-indigo-600 transition">Преподаватели</a>
                    <a href="/pricing" class="text-gray-700 hover:text-indigo-600 transition">Цены</a>
                    <a href="/contact" class="text-gray-700 hover:text-indigo-600 transition">Контакты</a>
                </div>
                <a href="/contact" class="bg-indigo-600 text-white px-6 py-2 rounded-full rounded-full hover:bg-indigo-700 transition">Записаться</a>
            </div>
        </div>
    </nav>

    <!-- Основной контент -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Футер -->
    <footer class="bg-gray-900 text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-2xl font-bold mb-4">Lingua Language School</p>
            <p>© {{ date('Y') }} Все права защищены</p>
        </div>
    </footer>
</body>
</html>