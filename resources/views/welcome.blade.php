<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title inertia>Mini Wallet</title>

    {{-- Fonts or global styles can go here --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    {{-- Vite entrypoint for Vue app --}}
    @vite('resources/js/main.js')
</head>
<body class="antialiased">
    <div id="app"></div>
</body>
</html>