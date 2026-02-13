<!DOCTYPE html>
<html lang="ky" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lingua — Эл аралык тил мектеби')</title>
    <meta name="description" content="@yield('meta-description', 'Lingua — англис, немис, испан, француз, кытай тилдерин кызыктуу жана натыйжалуу үйрөнүү мектеби. A1–C2 деңгээлдер, IELTS/ОРТ даярдоо, носитель мугалимдер.')">
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@next/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .brand-orange { color: #f97316; }
        .brand-blue { color: #1e40af; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Навбар -->
    <nav class="bg-white shadow-lg fixed top-0 w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center flex-wrap gap-4">
            <!-- Логотип + слоган -->
            <a href="/" class="flex items-center space-x-3">
                <img src="{{ asset('logo.png') }}" alt="Lingua" class="h-12">
                <div>
                    <div class="text-2xl font-bold brand-blue">Lingua</div>
                    <div class="text-sm text-gray-600">Тилдерди кызыктуу үйрөн!</div>
                </div>
            </a>

            <!-- Меню -->
            <div class="hidden md:flex space-x-10 text-lg font-medium">
                <a href="/" class="hover:brand-orange transition">Башкы</a>
                <a href="/courses" class="hover:brand-orange transition">Курстар</a>
                <a href="/teachers" class="hover:brand-orange transition">Мугалимдер</a>
                <a href="/reviews" class="hover:brand-orange transition">Пикирлер</a>
                <a href="/faq" class="hover:brand-orange transition">Суроо-жооп</a>
                <a href="/contacts" class="hover:brand-orange transition">Байланыш</a>
            </div>

            <!-- Поиск + телефон -->
            <div class="flex items-center space-x-4">
                <!-- Форма поиска -->
                <form action="{{ route('search') }}" method="GET" class="flex items-center">
                    <input type="text" name="q" placeholder="Издөө..." required class="px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 w-48">
                    <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded-r-lg hover:bg-orange-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>

                <!-- Телефон -->
                <a href="tel:+996703697184" class="bg-orange-500 text-white px-6 py-3 rounded-full hover:bg-orange-600 transition text-sm md:text-base">
                    +996 703 697 184
                </a>
            </div>
        </div>
    </nav>

    <main class="pt-24">
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12">
            <div>
                <img src="{{ asset('logo.png') }}" alt="Lingua" class="h-16 mb-4">
                <p class="text-gray-400">Тилдерди кызыктуу жана натыйжалуу үйрөнүү мектеби</p>
            </div>
            <div>
                <h4 class="font-bold mb-4">Курстар</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="/courses" class="hover:text-orange-400">Англис тили</a></li>
                    <li><a href="/courses" class="hover:text-orange-400">Немис тили</a></li>
                    <li><a href="/courses" class="hover:text-orange-400">Испан тили</a></li>
                    <li><a href="/courses" class="hover:text-orange-400">Француз тили</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-4">Байланыш</h4>
                <p class="text-gray-400">+996 703 697 184</p>
                <p class="text-gray-400">info@lingua.kg</p>
            </div>
            <div>
                <h4 class="font-bold mb-4">Социалдык тармактар</h4>
                <!-- Добавь ссылки на Instagram, WhatsApp и т.д. -->
            </div>
        </div>
        <p class="text-center mt-12 text-gray-500">© 2025 Lingua. Бардык укуктар корголгон.</p>
    </footer>

    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>