<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('kelas_coding', compact('courses'));
    }

    public function show($slug)
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        return view('courses.show', compact('course'));
    }

    public function myCourses()
    {
        $courses = auth()->user()->courses;
        return view('auth.my_courses', compact('courses'));
    }

    public function checkout($slug)
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        return view('checkout.course', compact('course'));
    }

    public function process(Request $request, $slug)
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        // Proses pembayaran
        auth()->user()->courses()->attach($course->id, [
            'purchased_at' => now()
        ]);
        
        return redirect()->route('checkout.success');
    }
}
