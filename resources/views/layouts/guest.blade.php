<!-- resources/views/components/guest-layout.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'LockerApp') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind + App Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-gradient-to-br from-blue-50 via-blue-100 to-blue-200 h-screen">

    <!-- Fullscreen center -->
    <div class="h-screen flex items-center justify-center px-4">
        <!-- Card (kompak) -->
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6">
            <!-- Logo + title (opsional, singkat) -->
            <div class="flex flex-col items-center mb-4">
                <!-- <img src="{{ asset('images/looker-id.jpg') }}" alt="Logo" class="h-10 w-auto mb-1" /> -->
                <img src="{{ asset('images/looker-id.jpg') }}" alt="Logo" class="h-12 w-auto object-contain rounded-full">
                <span class="ml-2 text-lg font-semibold text-gray-800">Looker.id</span>
                <p class="text-xs text-gray-500">Masuk untuk melanjutkan ke dashboard</p>
            </div>

            <!-- Slot: isi (form) -->
            <div>
                {{ $slot }}
            </div>
        </div>
    </div>

</body>
</html>
