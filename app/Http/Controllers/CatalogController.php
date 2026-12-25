<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // index mit Request Parameter
    public function index(Request $request) 
    {
        return view('catalog.index');
    }

    public function show()
    {
        return view('catalog.show');
    }
}
