@extends('layouts.app')
@section('title', 'Курстар жана баалар')
@section('content')
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-5xl font-bold text-center mb-16">Биздин курстар</h1>
        <div class="grid md:grid-cols-3 gap-10">
            <div class="bg-white p-10 rounded-3xl shadow-2xl text-center hover:scale-105 transition">
                <h3 class="text-3xl font-bold mb-6">Группалык сабактар</h3>
                <p class="text-5xl font-bold text-indigo-600 mb-6">8 900 с/ай</p>
                <ul class="text-left mb-8 space-y-3">
                    <li>8-10 адам</li>
                    <li>Жумасына 2 жолу × 90 мүнөт</li>
                    <li>Носитель + кыргыз мугалими</li>
                </ul>
                <a href="#form" class="block bg-indigo-600 text-white py-4 rounded-full text-xl font-bold">Катталуу</a>
            </div>
            <div class="bg-gradient-to-br from-indigo-600 to-purple-700 text-white p-12 rounded-3xl shadow-2xl text-center -mt-8">
                <span class="bg-white/20 px-6 py-2 rounded-full mb-6 inline-block">ЭҢ СҮЙМЫКТУУ</span>
                <h3 class="text-3xl font-bold mb-6">Жеке сабактар</h3>
                <p class="text-5xl font-bold mb-8">2 500 с/сабак</p>
                <a href="#form" class="block bg-white text-indigo-600 py-4 rounded-full text-xl font-bold">Катталуу</a>
            </div>
            <div class="bg-white p-10 rounded-3xl shadow-2xl text-center hover:scale-105 transition">
                <h3 class="text-3xl font-bold mb-6">Экзаменге даярдоо</h3>
                <p class="text-5xl font-bold text-indigo-600 mb-6">12 900 с/ай</p>
                <ul class="text-left mb-8 space-y-3">
                    <li>IELTS, TOEFL, Goethe, DELE, HSK</li>
                    <li>99% биринчи жолу тапшырат</li>
                </ul>
                <a href="#form" class="block bg-indigo-600 text-white py-4 rounded-full text-xl font-bold">Катталуу</a>
            </div>
        </div>
    </div>
</section>
@endsection