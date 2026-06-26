<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocsController extends Controller
{
    /**
     * Display docs details.
     */
    public function index()
    {
        return view('docs');
    }
}
