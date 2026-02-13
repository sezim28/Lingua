<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home']);
Route::get('/teachers', [PageController::class, 'teachers']);
Route::get('/reviews', [PageController::class, 'reviews']);
Route::get('/courses', [PageController::class, 'courses']);
Route::get('/faq', fn() => view('faq'))->name('faq');
Route::get('/contacts', fn() => view('contacts'))->name('contacts');
Route::get('/search', [PageController::class, 'search'])->name('search');
Route::post('/enroll', [PageController::class, 'enrollStore'])->name('enroll.store');

Route::post('/reviews/store', [PageController::class, 'reviewStore'])->name('review.store');

// Админка для заявок (без скобки в конце)
Route::get('/admin/enrollments', function () {
    return view('admin.enrollments', [
        'enrollments' => \Illuminate\Support\Facades\DB::table('enrollments')->latest()->get()
    ]);
});