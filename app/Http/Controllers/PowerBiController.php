<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PowerBiController extends Controller
{
    public function index()
    {
        return view('home.power_bi');
    }
}
