@props(['release'])

@php
    // Basis-Metadaten & Label-Fallback für Routing und Kartenkopf
    $slug = data_get($release, 'slug');
    $cover = data_get($release, 'cover_path');
    $label = 'FGM Studios';
    $FallbackImg = 'covers/cov-img.png';

    // Primärer Track (z. B. für Preis, Laufzeit und Preview-Audio in der Karte)
    $track = $release->tracks->first();
    $track = $release->tracks->first();
    
    // Genre-Bezeichnung (erst flaches Feld, dann Relation, sonst Fallback)
    $genreName = data_get($release, 'genre_name')
        ?? data_get($release, 'genre.name')
        ?? 'Ohne Genre';

    // Cover-Pfad normalisieren und öffentliche URL inkl. Placeholder-Fallback aufbauen
    $coverPath = $cover ? ltrim($cover, '/') : $FallbackImg;
    $coverUrl = file_exists(public_path($coverPath))
        ? asset($coverPath)
        : asset($FallbackImg);

    // Erscheinungsjahr aus year, release_date oder published_at ableiten
    $year = data_get($release, 'year')
        ?? $release->release_date?->format('Y')
        ?? $release->published_at?->format('Y');

    // Nur vorhandene Meta-Teile (ohne leere Werte/Slashes) für die Infozeile sammeln
    $metaParts = array_values(array_filter([
        $label ?? null,
        $genreName ?? null,
        $year,
    ]));
@endphp



<article class="group flex flex-col overflow-hidden rounded-xl border border-neutral-200 bg-white">
    {{-- Cover + Preis-Overlay unten rechts --}}
    <div class="relative aspect-square overflow-hidden bg-neutral-200">
        <a href="{{ route('catalog.show', $release) }}" class="block h-full w-full">
            <img
                src="{{ $coverUrl }}"
                alt="{{ $release->title }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]">
        </a>

        @if (isset($release->price_cents))
            <span class="pointer-events-none absolute right-3 bottom-3 rounded-lg bg-neutral-950/85 px-2.5 py-1 text-xs font-semibold text-white backdrop-blur-sm">
                {{ number_format($release->price_cents / 100, 2, ',', '.') }} €
            </span>
        @endif
    </div>

    {{-- Meta-Bereich --}}
    <div class="flex flex-1 flex-col justify-between gap-4 p-4">
        <div class="space-y-1">
            <div class="release-artist-title flex gap-1">
                <h2 class="release-artist font-bold text-neutral-900">{{ data_get($release, 'artist') }}</h2>
                <span>-</span>
                <h3 class="release-title font-regular text-neutral-900 mb-2">{{ data_get($release, 'title') }}</h3>
            </div>

            <div class="release-data flex flex-wrap items-center gap-1 text-xs text-neutral-500">
                @foreach ($metaParts as $part)
                    @if (! $loop->first)
                        <span aria-hidden="true">/</span>
                    @endif
                    <span>{{ $part }}</span>
                @endforeach
            </div>
        </div>

        @php
            $previewPath = data_get($track, 'preview_path');
            $previewUrl = $previewPath
                ? asset('audio/publish/' . ltrim((string) $previewPath, '/'))
                : null;

            $priceCents = data_get($track, 'price_cents');
            $priceFormatted = $priceCents !== null
                ? number_format((int) $priceCents / 100, 2, ',', '.') . ' €'
                : null;
        @endphp

        {{-- Mini-Player mit Zeit neben Wave + Kauf-Button --}}
        <div
            data-audio-player
            @if ($previewUrl)
                data-audio-src="{{ $previewUrl }}"
            @endif
            class="flex items-center gap-3 border-t border-neutral-100 pt-3">
            <button
                type="button"
                data-player-toggle
                @disabled(! $previewUrl)
                aria-label="Track abspielen"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-neutral-900 text-xs text-white transition hover:bg-amber-600 disabled:cursor-not-allowed disabled:opacity-40">
                <span data-player-icon>▶</span>
            </button>

            <div class="flex min-w-0 flex-1 items-center gap-2">
                <div
                    data-player-progress-track
                    class="h-1.5 flex-1 cursor-pointer overflow-hidden rounded-full bg-neutral-200">
                    <div data-player-progress class="h-full w-0 bg-amber-600 transition-[width] duration-75"></div>
                </div>
                <span data-player-time class="shrink-0 text-[11px] text-neutral-500 tabular-nums">
                    {{ $track?->formattedDuration() ?? '00:00' }}
                </span>
            </div>

            @if ($priceFormatted)
                <button
                    type="button"
                    aria-label="{{ data_get($release, 'title') }} für {{ $priceFormatted }} kaufen"
                    class="group/buy relative inline-grid shrink-0 overflow-hidden rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-semibold text-white tabular-nums transition hover:bg-amber-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-600">
                    <span class="col-start-1 row-start-1 transition duration-150 group-hover/buy:-translate-y-4 group-hover/buy:opacity-0">
                        {{ $priceFormatted }}
                    </span>
                    <span
                        aria-hidden="true"
                        class="col-start-1 row-start-1 translate-y-4 opacity-0 transition duration-150 group-hover/buy:translate-y-0 group-hover/buy:opacity-100">
                        Kaufen
                    </span>
                </button>
            @endif
        </div>
    </div>
</article>
    
