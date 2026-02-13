@extends('layouts.app')
@section('title', 'Пикирлер')

@section('content')
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-5xl md:text-6xl font-bold text-center mb-8 text-indigo-800">Окуучулардын пикири</h1>
        <p class="text-xl text-center text-gray-600 mb-16 max-w-3xl mx-auto">
            Биздин окуучулардын чыныгы пикирлери — бул биздин эң жакшы кепилдигибиз!
        </p>

        <!-- Форма добавления отзыва -->
        <div class="max-w-3xl mx-auto mb-20 bg-white p-10 rounded-3xl shadow-xl">
            <h2 class="text-3xl font-bold text-center mb-8">Сиздин пикириңизди калтырыңыз</h2>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-6 mb-8 rounded-r-lg">
                    <p class="font-bold">{{ session('success') }}</p>
                </div>
            @endif

            <form action="{{ route('review.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-lg font-medium mb-2">Аты-жөнүңүз</label>
                    <input type="text" name="student_name" required placeholder="Мисалы: Айжан" class="w-full p-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-lg font-medium mb-2">Пикириңиз</label>
                    <textarea name="text" rows="5" required placeholder="Сабактар кандай өттү? Эмне жакты? Эмне жакшыртса болот?" class="w-full p-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <div>
                    <label class="block text-lg font-medium mb-2">Тил</label>
                    <select name="language" required class="w-full p-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="ky">Кыргызча</option>
                        <option value="ru">Русский</option>
                        <option value="en">English</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-5 rounded-xl text-xl font-bold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-[1.02]">
                    Пикир калтыруу
                </button>
            </form>
        </div>

        <!-- Список отзывов в новом красивом формате -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($reviews as $review)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-3 transition duration-300">
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold">{{ $review->student_name }}</h3>
                        <span class="text-sm opacity-90">{{ date('d.m.Y', strtotime($review->created_at)) ?? 'Жаңы' }}</span>
                    </div>
                    <div class="mt-2">
                        @if($review->language == 'ky') Кыргызча @endif
                        @if($review->language == 'ru') Русский @endif
                        @if($review->language == 'en') English @endif
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex mb-4">
                        <span class="text-yellow-400 text-2xl">★★★★★</span>
                    </div>
                    <p class="text-gray-700 leading-relaxed">{{ $review->text }}</p>
                </div>
            </div>
            @endforeach
        </div>

        @if($reviews->isEmpty())
            <p class="text-center text-gray-500 text-xl mt-12">Азырынча пикирлер жок. Биринчиси сиз болуңуз!</p>
        @endif
    </div>
</section>

<!-- Спиннер при отправке формы -->
<div id="loading" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center">
    <div class="text-center">
        <div class="relative w-20 h-20 mx-auto mb-4">
            <div class="absolute inset-0 rounded-full border-8 border-indigo-500/30 animate-ping"></div>
            <div class="absolute inset-0 rounded-full border-8 border-t-indigo-500 border-r-indigo-500 border-b-indigo-500 border-l-transparent animate-spin"></div>
        </div>
        <h3 class="text-2xl font-bold text-white mb-2">Пикир жөнөтүлүүдө...</h3>
        <p class="text-lg text-white/80">Рахмат күткөнүңүз үчүн</p>
    </div>
</div>

<script>
    const reviewForm = document.querySelector('form[action="{{ route('review.store') }}"]');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function() {
            document.getElementById('loading').classList.remove('hidden');
        });
    }
</script>
@endsection