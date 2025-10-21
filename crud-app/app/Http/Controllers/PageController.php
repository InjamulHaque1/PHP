<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $title = 'Home';
        return view('home', compact('title'));
    }

    public function about()
    {
        $title = 'About';
        return view('about', compact('title'));
    }

    public function contact()
    {
        $title = 'Contact';
        return view('contact', compact('title'));
    }
}
