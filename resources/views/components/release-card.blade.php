@props(['release'])
@php
    $slug = data_get($release, 'slug');
    $cover = data_get($release, 'cover_path');
@endphp

<article class="release-card">
    <div>
        <div class="release-cover">
            @if ($cover)
                <img src="{{ asset(ltrim($cover, '/')) }}" alt="{{ data_get($release, 'title') }}">
            @endif
        </div>

        <h2 class="release-artist">{{ data_get($release, 'artist') }}</h2>
        <div class="release-data flex gap-1">
            <p class="release-title">{{ data_get($release, 'title') }}</p>
            <span>/</span>
            <p class="release-genre">{{ data_get($release, 'genre') }}</p>
            <span>/</span>
            <p class="release-year">{{ data_get($release, 'year') }}</p>
        </div>
        
    </div>
    
    <div class="audio-player"></div>
    <a href="{{ route('catalog.show', ['release' => $slug]) }}" class="release-link">
        Ausgabe öffnen
    </a>
</article>
    
