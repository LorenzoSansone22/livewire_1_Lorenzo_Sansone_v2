@props(['title' => ''])

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title !== '' ? $title : 'Livewire 1' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <x-navbar />

    <main class="container py-5">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>