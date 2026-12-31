<x-layout :title="$release->title">
    <article class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('catalog.index') }}" class="text-sm text-neutral-600 hover:underline">
            ← Zurück zum Katalog
        </a>

        <header class="space-y-2">
            <span class="inline-block rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium">
                {{ $release->genre->name }}
            </span>
            <h1 class="text-3xl font-bold">{{ $release->title }}</h1>
            @if ($release->published_at)
                <p class="text-sm text-neutral-500">
                    Erschienen am {{ $release->published_at->format('d.m.Y') }}
                </p>
            @endif
        </header>

        {{-- Schlanker Panel-Player (wird im nächsten Schritt mit audio-player.ts verdrahtet) --}}
        <div
            data-audio-player
            data-audio-src="{{ asset('audio/' . $release->audio_filename) }}"
            class="flex items-center gap-4 rounded-xl border p-4"
        >
            <button type="button" data-player-toggle class="rounded-lg bg-amber-600 px-4 py-2 text-white">
                Play
            </button>
            <div class="flex-1">
                <div class="h-2 overflow-hidden rounded bg-neutral-200">
                    <div data-player-progress class="h-full w-0 bg-amber-600"></div>
                </div>
            </div>
            <span data-player-time class="text-xs tabular-nums text-neutral-600">00:00</span>
        </div>
    </article>
</x-layout>