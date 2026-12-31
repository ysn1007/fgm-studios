<?php

namespace App\Http\Controllers;

use App\Models\Release;
use App\Models\Genre;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // index mit Request Parameter
    public function index(Request $request) 
    {
        
        // Query-Parameter absichern ( kein Array, kein Leerstring )
        $genreParam = $request->query('genre');
        $activeGenre = is_string($genreParam) && $genreParam !== '' ? $genreParam : null;

        // Alle Genres alphabetisch für die Filter-Pills laden
        $genres = Genre::query()
            ->orderBy('name')
            ->get();

        $releases = Release::query()
            //->with('genre')
            ->with([
                'genre',
                'tracks' => fn ($query) => $query->orderBy('sort_order'),
            ])
            ->when($activeGenre, function ($query, string $slug) {
                $query->whereHas('genre', function ($q) use ($slug) {
                    $q->where('slug', $slug);
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->get();

        return view('catalog.index', compact('releases', 'genres', 'activeGenre'));
    }

    public function show(Release $release)
    {
        $release->loadMissing('genre');

        return view('catalog.show', compact('release'));
    }
}
