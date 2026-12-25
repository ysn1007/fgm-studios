@props(['release'])

@php
    $slug = data_get($release, 'slug');
    $cover = data_get($release, 'cover_path');
    $genreName = data_get($release, 'genre_name')
        ?? data_get($release, 'genre.name')
        ?? 'Ohne Genre';

    $coverPath = $cover ? ltrim($cover, '/') : 'covers/cov-img.png';
    $coverUrl = file_exists(public_path($coverPath))
        ? asset($coverPath)
        : asset('covers/cov-img.png');
@endphp

<article class="release-card">
    <div>
        <div class="release-cover">
            <img src="{{ $coverUrl }}" alt="{{ data_get($release, 'title') }}">
        </div>

        <h2 class="release-artist">{{ data_get($release, 'artist') }}</h2>
        <div class="release-data flex gap-1">
            <p class="release-title">{{ data_get($release, 'title') }}</p>
            <span>/</span>
            <p class="release-genre">{{ $genreName }}</p>
            <span>/</span>
            <p class="release-year">{{ data_get($release, 'year') }}</p>
        </div>
        
    </div>
    
    <div class="audio-player">Audio-Player</div>
    <a href="{{ route('catalog.show', ['release' => $slug]) }}" class="release-link">
        Ausgabe öffnen
    </a>
</article>
    
