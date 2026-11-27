<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

// MVC: CONTROLLER voor de manager-homepage (Wireframe-01).
class HomeController extends Controller
{
    public function index(): View
    {
        return view('home');
    }
}
