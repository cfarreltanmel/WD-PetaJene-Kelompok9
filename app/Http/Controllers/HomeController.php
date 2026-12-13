<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Display the water source directory home page.
     */
    public function index(): View
    {
        return view('home');
    }
}
