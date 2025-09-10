<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function dashboard()
    {
        return view('auth.dashboard');
    }

    public function myCourses()
    {
        return view('auth.my_courses');
    }
}
