<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Pages
    public function home()
    {
        return view('pages.index');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function kelasCoding()
    {
        return view('pages.kelas_coding');
    }

    public function quiz()
    {
        return view('pages.quiz');
    }

    public function daftarQuiz()
    {
        return view('pages.daftar_quiz');
    }

    public function bantuan()
    {
        return view('pages.bantuan');
    }

    public function blog()
    {
        return view('pages.blog');
    }

    public function login()
    {
        return view('pages.login');
    }

    public function daftar()
    {
        return view('pages.daftar');
    }

    // Login Area
    public function certificates()
    {
        return view('login.certificates');
    }

    public function coursePlayer()
    {
        return view('login.course-player');
    }

    public function dashboard()
    {
        return view('login.dashboard');
    }

    public function discussion()
    {
        return view('login.discussion');
    }

    public function myCourses()
    {
        return view('login.my-courses');
    }

    public function profileSettings()
    {
        return view('login.profile-settings');
    }

    public function quizPlayer()
    {
        return view('login.quiz-player');
    }

    public function sidebarTemplate()
    {
        return view('login.sidebar-template');
    }

    public function checkout()
       {
           return view('pages.checkout');
       }

    public function success()
    {
        return view('pages.success');
    }

    public function certificate()
    {
        return view('login.certificates');
    }

    public function settings()
    {
        return view('login.profile-settings');
    }
}
