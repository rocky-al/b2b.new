<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Home';
        return view('index', compact('title'));
    }

    public function contactUs(Request $request)
    {
        $title = 'Contact Us';
        return view('contact', compact('title'));
    }
}
