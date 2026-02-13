@extends('layouts.app')
@section('title', 'Байланыш')
@section('content')
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-4xl font-bold text-center mb-16">Байланыш</h1>

        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-2xl font-bold mb-6">Бизди табуу</h2>
                <p class="text-lg mb-4">Адрес: Бишкек, Чүй проспектиси, 123</p>
                <p class="text-lg mb-4">Телефон: +996 703 697 184</p>
                <p class="text-lg mb-4">Email: info@lingua.kg</p>
            </div>
            <div>
                <!-- Google Maps -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2928.123456789!2d74.612345678!3d42.87654321!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDLCsDUyJzM1LjYiTiA3NMKwMzYnNDQuNiJF!5e0!3m2!1sru!2skg!4v1634567890123" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>
@endsection