<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('layout.pages.home');
    }

    public function contato()
    {
        return view('layout.pages.contato');
    }

    public function sobre()
    {
        return view('layout.pages.sobre');
    }
}
