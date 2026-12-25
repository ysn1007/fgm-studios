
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