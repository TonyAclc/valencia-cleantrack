<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the landing page for Valencia CleanTrack.
     */
    public function index(): View
    {
        return view('landingpage');
    }
}
