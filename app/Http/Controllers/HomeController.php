<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'isLoggedIn' => Auth::check(),
            'username'   => Auth::check() ? Auth::user()->username : null,
        ]);
    }
}
