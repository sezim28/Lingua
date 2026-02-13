@extends('layouts.app')
@section('title', 'Издөө: ' . $query)

@section('content')
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-4xl font-bold text-center mb-8">Издөө натыйжалары: "{{ $query }}"</h1>

        @if($teachers->isNotEmpty())
            <h2 class="text-3xl font-bold mb-6">Мугалимдер</h2>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($teachers as $teacher)
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold">{{ $teacher->name }}</h3>
                    <p class="text-indigo-600">{{ $teacher->language }}</p>
                    <p class="text-gray-600 mt-2">{{ Str::limit($teacher->bio, 100) }}</p>
                    <a href="/teachers" class="text-indigo-600 hover:underline">Толук маалымат</a>
                </div>
                @endforeach
            </div>
        @endif

        @if($reviews->isNotEmpty())
            <h2 class="text-3xl font-bold mt-12 mb-6">Пикирлер</h2>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($reviews as $review)
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold">{{ $review->student_name }}</h3>
                    <p class="text-gray-600 mt-2">{{ Str::limit($review->text, 100) }}</p>
                </div>
                @endforeach
            </div>
        @endif

        <!--@if($courses->isNotEmpty())
            <h2 class="text-3xl font-bold mt-12 mb-6">Курстар</h2>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($courses as $course)
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold">{{ $course->title }}</h3>
                    <p class="text-gray-600 mt-2">{{ Str::limit($course->description, 100) }}</p>
                </div>
                @endforeach
            </div>
        @endif-->

        @if($teachers->isEmpty() && $reviews->isEmpty() && $courses->isEmpty())
            <p class="text-center text-xl text-gray-600">Эч нерсе табылган жок. Башка сөз менен издөөңүз.</p>
        @endif
    </div>
</section>
@endsection