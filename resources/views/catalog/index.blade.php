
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
        
        <section id="releases" class="catalog-section" aria-label="Releases">
            <nav aria-label="Genres filtern" class="mb-6 flex flex-wrap gap-2">
                <a
                    href="{{ route('catalog.index') }}"
                    @if (! $activeGenre) aria-current="true" @endif
                    class="rounded-full border px-4 py-1.5 text-sm font-medium transition
                        {{ ! $activeGenre
                            ? 'border-amber-600 bg-amber-600 text-white'
                            : 'border-neutral-300 bg-white text-neutral-700 hover:border-amber-500' }}"
                >
                    Alle
                </a>

                @foreach ($genres as $genre)
                    @php($isActive = $activeGenre === $genre->slug)
                    <a
                        href="{{ route('catalog.index', ['genre' => $genre->slug]) }}"
                        @if ($isActive) aria-current="true" @endif
                        class="rounded-full border px-4 py-1.5 text-sm font-medium transition
                            {{ $isActive
                                ? 'border-amber-600 bg-amber-600 text-white'
                                : 'border-neutral-300 bg-white text-neutral-700 hover:border-amber-500' }}"
                    >
                        {{ $genre->name }}
                    </a>
                @endforeach
            </nav>
            <div class="catalog-grid">
            @foreach ($releases as $release)
                <x-release-card :release="$release" />
            @endforeach
            </div>
        </section>

    </x-content>

    <x-footer />
</body>
</html>