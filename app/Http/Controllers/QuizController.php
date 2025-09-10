<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function demo()
    {
        return view('quiz');
    }

    public function index()
    {
        $quizzes = Quiz::all();
        return view('auth.quiz.index', compact('quizzes'));
    }

    public function start($slug)
    {
        $quiz = Quiz::where('slug', $slug)->firstOrFail();
        return view('auth.quiz.start', compact('quiz'));
    }

    public function submit(Request $request, $slug)
    {
        $quiz = Quiz::where('slug', $slug)->firstOrFail();
        // Proses jawaban quiz
        // ...
        return redirect()->route('quiz.results', $quiz->id);
    }
}
