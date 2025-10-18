<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PedomanJamController extends Controller
{
    /**
     * Display the schedule guide page.
     */
    public function index()
    {
        return view('pedoman-jam');
    }
}
