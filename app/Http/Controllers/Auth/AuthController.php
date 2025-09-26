<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function login(Request $request)
    {
        $title = 'Login';
        $isLogin = 1;
        return view('login', compact('title', 'isLogin'));
    }
}
