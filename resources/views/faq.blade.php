@extends('layouts.app')
@section('title', 'Суроо-жооп')
@section('content')
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-6">
        <h1 class="text-4xl font-bold text-center mb-16">Көп берилүүчү суроолор</h1>

        <div class="bg-gray-50 rounded-xl p-6">
    <button class="faq-toggle w-full text-left text-xl font-bold flex justify-between items-center">
        <span>Мугалимдер чыныгы носительдерби?</span>
        <span class="text-2xl">+</span>
    </button>
    <div class="faq-content hidden mt-4 text-gray-700">
        Ооба, биздин мугалимдердин көбү — чыныгы носительдер (UK, USA, Germany, Spain, China ж.б.). Ошондой эле тажрыйбалуу кыргыз тилдеринде сабак берген мугалимдер да бар.
    </div>
</div>

<div class="bg-gray-50 rounded-xl p-6">
    <button class="faq-toggle w-full text-left text-xl font-bold flex justify-between items-center">
        <span>Онлайн сабактар кандай өтөт?</span>
        <span class="text-2xl">+</span>
    </button>
    <div class="faq-content hidden mt-4 text-gray-700">
        Zoom же Google Meet аркылуу өтөт. Сабак учурунда экран бөлүшүү, интерактивдүү такта жана бардык керектүү материалдар колдонулат.
    </div>
</div>

<div class="bg-gray-50 rounded-xl p-6">
    <button class="faq-toggle w-full text-left text-xl font-bold flex justify-between items-center">
        <span>Акысыз пробный сабак барбы?</span>
        <span class="text-2xl">+</span>
    </button>
    <div class="faq-content hidden mt-4 text-gray-700">
        Ооба, биринчи сабак акысыз. Бул сиздин деңгээлиңизди аныктоого жана мугалим менен таанышууга мүмкүнчүлүк берет.
    </div>
</div>

<div class="bg-gray-50 rounded-xl p-6">
    <button class="faq-toggle w-full text-left text-xl font-bold flex justify-between items-center">
        <span>Төлөм кандай жолдор менен кабыл алынат?</span>
        <span class="text-2xl">+</span>
    </button>
    <div class="faq-content hidden mt-4 text-gray-700">
        Эл аралык которуу (банковский перевод), карта аркылуу (Visa, Mastercard, Элкарт), наличные жана балдар үчүн ай сайын төлөө мүмкүн.
    </div>
</div>

<div class="bg-gray-50 rounded-xl p-6">
    <button class="faq-toggle w-full text-left text-xl font-bold flex justify-between items-center">
        <span>Сабакты өткөрүп жиберсем болобу?</span>
        <span class="text-2xl">+</span>
    </button>
    <div class="faq-content hidden mt-4 text-gray-700">
        Ооба, бирок алдын ала кабарласаңыз — өткөрүлгөн сабакты кийинки жумада же башка күндө өтө аласыз (график боюнча макулдашуу менен).
    </div>
</div>

            <!-- Добавь ещё 5–6 вопросов по аналогии -->
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.faq-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const content = btn.nextElementSibling;
            content.classList.toggle('hidden');
            btn.querySelector('span:last-child').textContent = content.classList.contains('hidden') ? '+' : '−';
        });
    });
</script>
@endsection