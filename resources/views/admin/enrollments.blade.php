@extends('layouts.app')
@section('title', 'Арыздар')
@section('content')
<div class="py-32 max-w-6xl mx-auto px-6">
    <h1 class="text-6xl font-bold text-center mb-16 text-indigo-800">Бардык арыздар ({{ $enrollments->count() }})</h1>
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                <tr>
                    <th class="px-8 py-6 text-left">Аты</th>
                    <th class="px-8 py-6 text-left">Телефон</th>
                    <th class="px-8 py-6 text-left">Email</th>
                    <th class="px-8 py-6 text-left">Курс</th>
                    <th class="px-8 py-6 text-left">Дата</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($enrollments as $e)
                <tr class="hover:bg-indigo-50 transition">
                    <td class="px-8 py-6 font-semibold">{{ $e->name }}</td>
                    <td class="px-8 py-6"><a href="tel:{{ $e->phone }}" class="text-indigo-600 hover:underline">{{ $e->phone }}</a></td>
                    <td class="px-8 py-6">{{ $e->email }}</td>
                    <td class="px-8 py-6">{{ $e->course }}</td>
                    <td class="px-8 py-6 text-gray-600">{{ $e->created_at->format('d.m.Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection