
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FGM Studios</title>
    
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-header />

    <x-content>
        @php
            $items = $releases ?? collect([
                ['slug' => 'abendrot-sessions', 'title' => 'Abendrot Sessions', 'artist' => 'FGM Ensemble', 'genre' => 'Ambient', 'year' => '2026', 'cover' => null],
                ['slug' => 'druckerschwaerze-ep', 'title' => 'Druckerschwärze EP', 'artist' => 'Nordlicht Tape', 'genre' => 'Downtempo', 'year' => '2026', 'cover' => null],
                ['slug' => 'sonntag-im-studio', 'title' => 'Sonntag im Studio', 'artist' => 'Klangwerk', 'genre' => 'Jazz', 'year' => '2025', 'cover' => null],
                ['slug' => 'Gehorsam', 'title' => 'Gehorsam', 'artist' => 'Geistesblitz', 'genre' => 'chill', 'year' => '2024', 'cover' => null],
            ]);
        @endphp
        <section id="releases" class="catalog-section" aria-label="Releases">
            <div class="catalog-grid">
            @foreach ($items as $release)
                <x-release-card :release="$release" />
            @endforeach
            </div>
        </section>

    </x-content>

    <x-footer />
</body>
</html>