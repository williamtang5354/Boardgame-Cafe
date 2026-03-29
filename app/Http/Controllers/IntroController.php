<?php

namespace App\Http\Controllers;

class IntroController extends Controller
{
    // Show the introduction / home page
    public function index()
    {
        return view('intro');
    }
}
