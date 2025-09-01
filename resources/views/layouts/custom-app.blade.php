<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Looker.id') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 bg-white shadow z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Left: Logo & Links -->
                <div class="flex items-center space-x-6">
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="flex items-center">
                        <!-- <img src="/logo.png" alt="Logo" class="h-8 w-auto"> -->
                        <img src="{{ asset('images/looker-id.jpg') }}" alt="Logo" class="h-12 w-auto object-contain rounded-full">
                        <span class="ml-2 text-lg font-semibold text-gray-800">Looker.id</span>
                    </a>

                    <!-- Navigation Links -->
                    <div class="hidden sm:flex space-x-6">
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-blue-600 font-medium">Dashboard Admin</a>
                            <a href="{{ route('admin.lokers') }}" class="text-gray-600 hover:text-blue-600 font-medium">Kelola Loker</a>
                            <a href="{{ route('admin.users') }}" class="text-gray-600 hover:text-blue-600 font-medium">Daftar User</a>
                            <a href="{{ route('admin.riwayatPenitipan') }}" class="text-gray-600 hover:text-blue-600 font-medium">Riwayat Penitipan</a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="text-gray-600 hover:text-blue-600 font-medium">Dashboard</a>
                            <a href="{{ route('user.lokers') }}" class="text-gray-600 hover:text-blue-600 font-medium">Loker Aktif Saya</a>
                            <a href="{{ route('lokers.scan') }}" class="text-gray-600 hover:text-blue-600 font-medium">Scan QR</a>
                            <a href="{{ route('user.verifikasi.wajah') }}" class="text-gray-600 hover:text-blue-600 font-medium">Scan Wajah</a>
                            <a href="{{ route('user.riwayat') }}" class="text-gray-600 hover:text-blue-600 font-medium">Riwayat</a>
                        @endif
                    </div>
                </div>

                <!-- Right: Dropdown -->
                <div class="hidden sm:flex sm:items-center">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center text-sm font-semibold text-gray-700 hover:text-blue-600">
                                {{ Auth::user()->name }}
                                <svg class="ms-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Logout
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <!-- CDN Scripts (tambahkan sebelum </body>) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!--CDN kamera-->
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <!-- SweetAlert dari session -->
    <script>
        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                title: 'Gagal!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonText: 'OK'
            });
        @endif
    </script>

    <!-- Tempat inject script tambahan -->
    @stack('scripts')

</body>
</html>
