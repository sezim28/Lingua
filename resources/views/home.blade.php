@extends('layouts.app')
@section('title', 'Lingua — Эл аралык тил мектеби')

@section('content')
<!-- Главный герой (шрифты уменьшены, добавлен подзаголовок) -->
<section class="relative h-[80vh] flex items-center justify-center text-center text-white overflow-hidden">
    <div class="absolute inset-0">
        <img src="{{ asset('hero.jpeg') }}" class="w-full h-full object-cover" alt="Lingua">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/80 to-indigo-900/80"></div>
    </div>

    <div class="relative z-10 max-w-5xl px-6">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
            Тилдерди <span class="text-orange-400">кызыктуу</span> жана <span class="text-orange-400">натыйжалуу</span> үйрөнүңүз!
        </h1>
        <p class="text-xl md:text-2xl mb-10 opacity-95 max-w-3xl mx-auto">
            Англис, немис, испан, француз, кытай, корейче жана япон тилдери — бардык деңгээлдерде (A1–C2), онлайн жана оффлайн, носитель мугалимдер менен.
        </p>
        <div class="space-x-6">
            <a href="#form" class="inline-block bg-orange-500 hover:bg-orange-600 text-white text-xl md:text-2xl font-bold px-10 py-5 rounded-full shadow-2xl transform hover:scale-110 transition duration-300">
                Акысыз пробный сабак
            </a>
            <a href="/courses" class="inline-block border-4 border-white hover:bg-white hover:text-indigo-700 text-xl md:text-2xl font-bold px-10 py-5 rounded-full transition duration-300">
                Курстарды көрүү
            </a>
        </div>
    </div>

    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2">
        <p class="animate-bounce text-5xl">↓</p>
    </div>
</section>

<!-- Галерея изображений после героя (до "Эмне үчүн Lingua?") -->
<section class="py-16 bg-gradient-to-b from-blue-900/20 to-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-3 gap-6">
            <img src="{{ asset('class1.jpeg') }}" class="rounded-2xl shadow-2xl object-cover h-80 w-full hover:scale-105 transition duration-500" alt="Тил сабагы">
            <img src="{{ asset('class2.jpeg') }}" class="rounded-2xl shadow-2xl object-cover h-80 w-full hover:scale-105 transition duration-500" alt="Окуучулар менен">
            <img src="{{ asset('teacher3.jpeg') }}" class="rounded-2xl shadow-2xl object-cover h-80 w-full hover:scale-105 transition duration-500" alt="Мугалим">
        </div>
    </div>
</section>

<!-- Добавленная информация: преимущества + уровни курсов -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-16 text-indigo-800">Эмне үчүн Lingua?</h2>
        <div class="grid md:grid-cols-3 gap-12 mb-20">
            <div class="text-center transform hover:scale-105 transition duration-300">
                <div class="text-7xl mb-6">🌍</div>
                <h3 class="text-2xl font-bold mb-4">Носитель мугалимдер</h3>
                <p class="text-lg text-gray-600">UK, USA, Germany, Spain, China — чыныгы носительдер, тажрыйбалуу жана сертификаттуу</p>
            </div>
            <div class="text-center transform hover:scale-105 transition duration-300">
                <div class="text-7xl mb-6">🕒</div>
                <h3 class="text-2xl font-bold mb-4">Ыңгайлуу график</h3>
                <p class="text-lg text-gray-600">Эртең мененден кечке чейин, онлайн жана оффлайн, жеке жана группалык сабактар</p>
            </div>
            <div class="text-center transform hover:scale-105 transition duration-300">
                <div class="text-7xl mb-6">🏆</div>
                <h3 class="text-2xl font-bold mb-4">Натыйжага кепилдик</h3>
                <p class="text-lg text-gray-600">99% окуучулар IELTS, TOEFL, ОРТ, Goethe, DELE экзамендерин биринчи жолу тапшырат</p>
            </div>
        </div>

        <!-- Уровни курсов -->
        <h3 class="text-3xl font-bold text-center mb-10">Бардык деңгээлдер үчүн курстар</h3>
        <div class="grid md:grid-cols-4 gap-8 text-center">
            <div class="bg-gray-100 p-8 rounded-xl">
                <h4 class="text-2xl font-bold mb-4">A1–A2</h4>
                <p>Башталгыч деңгээл</p>
            </div>
            <div class="bg-gray-100 p-8 rounded-xl">
                <h4 class="text-2xl font-bold mb-4">B1–B2</h4>
                <p>Орто деңгээл</p>
            </div>
            <div class="bg-gray-100 p-8 rounded-xl">
                <h4 class="text-2xl font-bold mb-4">C1–C2</h4>
                <p>Жогорку деңгээл</p>
            </div>
            <div class="bg-gray-100 p-8 rounded-xl">
                <h4 class="text-2xl font-bold mb-4">Экзамен даярдоо</h4>
                <p>IELTS, TOEFL, ОРТ, Goethe</p>
            </div>
        </div>
    </div>
</section>

<!-- Большая форма (оставляем как есть, но с новой информацией) -->
<section id="form" class="py-24 bg-gradient-to-br from-indigo-600 to-purple-800 text-white">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-12">Бүгүн эле баштаңыз!</h2>
        <p class="text-xl mb-10 max-w-3xl mx-auto">Акысыз пробный сабак — бул сиздин тил деңгээлиңизди аныктоо жана биринчи сабакты көрүү мүмкүнчүлүгү!</p>
        <form action="/enroll" method="POST" class="grid md:grid-cols-2 gap-6 max-w-3xl mx-auto">
            @csrf
            <input type="text" name="name" placeholder="Аты-жөнүз" required class="p-5 text-lg rounded-xl text-gray-900">
            <input type="tel" name="phone" placeholder="+996 ___ ___ ___" required class="p-5 text-lg rounded-xl text-gray-900">
            <input type="email" name="email" placeholder="Email" required class="p-5 text-lg rounded-xl text-gray-900">
            <select name="course" required class="p-5 text-lg rounded-xl text-gray-900">
                <option value="">Тилди тандаңыз</option>
                <option>Англис тили</option>
                <option>Немис тили</option>
                <option>Испан тили</option>
                <option>Француз тили</option>
                <option>Кытай тили</option>
            </select>
            <button type="submit" class="md:col-span-2 bg-orange-500 hover:bg-orange-600 text-white text-2xl font-bold py-6 rounded-xl shadow-2xl transform hover:scale-105 transition">
                Акысыз сабакка жазылуу
            </button>
        </form>
        @if(session('success'))
            <div class="mt-12 text-3xl font-bold bg-white/20 backdrop-blur rounded-2xl py-6 px-10 inline-block">
                {{ session('success') }}
            </div>
        @endif
    </div>
</section>

<!-- Спиннер (оставляем как есть) -->
<div id="loading" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center">
    <div class="text-center">
        <div class="w-20 h-20 border-8 border-white/30 border-t-white rounded-full animate-spin mb-6"></div>
        <p class="text-white text-3xl font-bold">Арыз жөнөтүлүүдө...</p>
    </div>
</div>

<script>
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', () => {
            document.getElementById('loading').classList.remove('hidden');
        });
    }
</script>

<!-- Спиннер при отправке формы (текст уменьшен) -->
<div id="loading" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center">
    <div class="text-center">
        <div class="relative w-20 h-20 mx-auto mb-4">
            <div class="absolute inset-0 rounded-full border-8 border-indigo-500/30 animate-ping"></div>
            <div class="absolute inset-0 rounded-full border-8 border-t-indigo-500 border-r-indigo-500 border-b-indigo-500 border-l-transparent animate-spin"></div>
        </div>
        <h3 class="text-2xl font-bold text-white mb-2">Арыз жөнөтүлүүдө...</h3>
        <p class="text-lg text-white/80">Бир аз күтүңүз</p>
    </div>
</div>

<script>
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            document.getElementById('loading').classList.remove('hidden');
        });
    }
</script>
@endsection