<?php

namespace App\Http\Controllers;

class LegacyMailController extends Controller
{
    public function complaint()
    {
        return redirect()->route('home');
    }

    public function suggestion()
    {
        return redirect()->route('home');
    }
}
