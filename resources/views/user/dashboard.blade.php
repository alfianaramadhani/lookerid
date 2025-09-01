@extends('layouts.custom-app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Welcome Section -->
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-extrabold text-indigo-600 mb-4 animate-fade-in">
            Selamat Datang, {{ Auth::user()->name }} 👋
        </h1>
        <p class="text-gray-600 mt-2">Kelola penitipan barang Anda dengan mudah.</p>
    </div>

    <!-- Action Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Mulai Penitipan -->
        <a href="{{ route('lokers.scan') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow p-6 flex flex-col items-center justify-center transition transform hover:scale-105">
            <svg class="w-12 h-12 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM14 4a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V4zM3 14a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1v-4zM14 14a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
            </svg>
            <span class="text-xl font-semibold">Akses QR Code</span>
            <p class="text-sm text-white/80 mt-2">Scan QR Code untuk membuka loker</p>
        </a>



        <!-- Akses Loker dengan Wajah -->
        <a href="{{ route('user.verifikasi.wajah') }}" 
        class="bg-purple-600 hover:bg-purple-700 text-white rounded-xl shadow p-6 flex flex-col items-center justify-center transition transform hover:scale-105">
            <svg class="w-12 h-12 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-xl font-semibold">Akses Wajah</span>
            <p class="text-sm text-white/80 mt-2">Scan wajah untuk membuka loker</p>
        </a>

        <!-- Cek Loker Saya -->
        <a href="{{ route('user.lokers') }}" 
           class="bg-green-600 hover:bg-green-700 text-white rounded-xl shadow p-6 flex flex-col items-center justify-center transition transform hover:scale-105">
            <svg class="w-12 h-12 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2-.895 2-2zM6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="text-xl font-semibold">Loker Saya</span>
            <p class="text-sm text-white/80 mt-2">Lihat status loker aktif penitipan Anda</p>
        </a>

        <!-- Riwayat -->

        <a href="{{ route('user.riwayat') }}"
        aria-label="Riwayat Penitipan"
        class="bg-yellow-600 hover:bg-yellow-700 text-white rounded-xl shadow p-6 flex flex-col items-center justify-center transition transform hover:scale-105">
            <svg class="w-12 h-12 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>

            <span class="text-xl font-semibold">Riwayat Penitipan</span>
            <p class="text-sm text-white/80 mt-2">Lihat riwayat penitipan Anda</p>
        </a>
    </div>
</div>
@endsection
