@extends('layouts.app')
@section('title', 'Мугалимдер')

@section('content')
<section class="py-24 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-5xl md:text-6xl font-bold text-center mb-6 text-indigo-800">
            Биздин мугалимдер — чыныгы профессионалдар
        </h1>
        <p class="text-xl text-center text-gray-600 mb-16 max-w-4xl mx-auto">
            Носительлер жана тажрыйбалуу кыргыз мугалимдер — ар бир окуучу үчүн жеке мамиле, кепилденген натыйжа жана кызыктуу сабактар
        </p>

        <!-- Список преподавателей в красивых карточках -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($teachers as $teacher)
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden transform hover:-translate-y-4 hover:shadow-2xl transition duration-300">
                <!-- Фото преподавателя -->
                <div class="relative h-80 overflow-hidden">
                    <img src="{{ $teacher->photo ?? asset('images/default-teacher.jpg') }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover transition duration-500 hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <h3 class="text-2xl font-bold">{{ $teacher->name }}</h3>
                        <p class="text-lg opacity-90">{{ $teacher->language }}</p>
                    </div>
                </div>

                <!-- Информация о преподавателе -->
                <div class="p-8">
                    <div class="space-y-6">
                        <!-- Опыт и специализация -->
                        <div class="flex items-start">
                            <span class="text-3xl mr-4">🏆</span>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Тажрыйбасы</h4>
                                <p class="text-gray-700">10+ жыл тил үйрөтүүдө, 500+ окуучуларды даярдады</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <span class="text-3xl mr-4">📚</span>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Адистиги</h4>
                                <p class="text-gray-700">{{ $teacher->bio ?? 'Разговорный тил, грамматика, IELTS/ОРТ даярдоо, бизнес-тил' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <span class="text-3xl mr-4">🌍</span>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Келип чыгышы</h4>
                                <p class="text-gray-700">UK/USA/Germany/Spain/Kyrgyzstan — чыныгы носитель же тажрыйбалуу жергиликтүү мугалим</p>
                            </div>
                        </div>
                    </div>

                    <!-- Кнопка связи -->
                    <a href="tel:+996703697184" class="mt-8 block w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-xl text-center font-bold text-lg hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-[1.02]">
                        Байланышуу
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        @if($teachers->isEmpty())
            <p class="text-center text-gray-500 text-2xl mt-12">Азырынча мугалимдер кошулган жок. Келечекте көп болот!</p>
        @endif

        <!-- Дополнительная информация внизу -->
        <div class="mt-20 text-center">
            <h2 class="text-4xl font-bold mb-8">Ар бир мугалим — сиздин ийгилигиңиздин ачкычы</h2>
            <p class="text-xl text-gray-700 max-w-4xl mx-auto">
                Биздин мугалимдер — бул жөн гана тилди үйрөткөндөр эмес, сиздин максаттарыңызды түшүнгөн жана жеке программаны түзгөн профессионалдар. Ар бир сабак — бул мотивация, практика жана натыйжа!
            </p>
        </div>
    </div>
</section>
@endsection