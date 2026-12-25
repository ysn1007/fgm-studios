<?php

namespace App\Http\Controllers;

use App\Models\Release;

class CatalogController extends Controller
{
    // index mit Request Parameter
    public function index() 
    {

        $releases = Release::query()
            ->with('genre')
            ->latest('published_id')
            ->latest('id')
            ->get();

        return view('catalog.index', compact('releases'));
    }

    public function show(Release $release)
    {
        $release->loadMissing('genre');

        return view('catalog.show', compact('release'));
    }
}
