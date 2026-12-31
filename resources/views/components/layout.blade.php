{{-- resources/views/components/layout.blade.php --}}
@props(['title' => 'FGM Studios'])
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-50 text-neutral-900">
    {{-- Header / Nav --}}
    <x-header />

    <main class="mx-auto max-w-6xl px-4 py-8">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <x-footer />
</body>
</html>