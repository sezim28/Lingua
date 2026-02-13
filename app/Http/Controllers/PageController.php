<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function teachers()
    {
        $teachers = DB::table('teachers')->get();
        return view('teachers', compact('teachers'));
    }

    public function reviews()
    {
        $reviews = DB::table('reviews')->inRandomOrder()->get();
        return view('reviews', compact('reviews'));
    }

    public function courses()
    {
        return view('courses');
    }

    public function enrollStore(Request $request)
    {
        $request->validate([
            'name'   => 'required',
            'phone'  => 'required',
            'email'  => 'required|email',
            'course' => 'required',
        ]);

        DB::table('enrollments')->insert([
            'name'       => $request->name,
            'phone'      => $request->phone,
            'email'      => $request->email,
            'course'     => $request->course,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Арызыңыз кабыл алынды! Жакында чалалык');
    }

    // Новый метод для добавления отзыва
    public function reviewStore(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:100',
            'text'         => 'required|string|max:500',
            'language'     => 'required|in:ky,ru,en',
        ]);

        DB::table('reviews')->insert([
            'student_name' => $request->student_name,
            'text'         => $request->text,
            'language'     => $request->language,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return back()->with('success', 'Сиздин пикириңиз кабыл алынды! Рахмат!');
    }
    public function search(Request $request)
{
    $query = $request->input('q');

    $teachers = DB::table('teachers')
        ->where('name', 'like', "%{$query}%")
        ->orWhere('language', 'like', "%{$query}%")
        ->orWhere('bio', 'like', "%{$query}%")
        ->get();

    $reviews = DB::table('reviews')
        ->where('student_name', 'like', "%{$query}%")
        ->orWhere('text', 'like', "%{$query}%")
        ->get();

    return view('search', compact('teachers', 'reviews', 'query'));
}
}