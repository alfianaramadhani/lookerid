@extends('layouts.custom-app')

@section('header')
    <h2 class="font-semibold text-2xl text-gray-900 leading-tight">
        Dashboard Admin
    </h2>
@endsection

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-lg rounded-lg p-8 border border-gray-200">
            <h3 class="text-3xl font-extrabold text-indigo-600 mb-4 animate-fade-in">
                Selamat Datang, <span class="capitalize">{{ Auth::user()->name }}</span>!
            </h3>
            <p class="text-gray-700 text-lg mb-8">
                Ini adalah panel admin <span class="font-semibold text-indigo-700">Looker.id</span>.
            </p>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <a href="{{ route('admin.lokers') }}" 
            class="block bg-indigo-100 rounded-lg p-4 shadow hover:shadow-md transition-shadow cursor-pointer hover:bg-indigo-200">
                <h4 class="text-indigo-700 font-semibold mb-2">Jumlah Loker</h4>
                <p class="text-2xl font-bold text-indigo-900">{{ \App\Models\Loker::count() }}</p>
            </a>

            <a href="{{ route('admin.riwayatPenitipan') }}" 
            class="block bg-green-100 rounded-lg p-4 shadow hover:shadow-md transition-shadow cursor-pointer hover:bg-green-200">
                <h4 class="text-green-700 font-semibold mb-2">Sesi Aktif</h4>
                <p class="text-2xl font-bold text-green-900">{{ \App\Models\PenitipanSession::where('status', 'aktif')->count() }}</p>
            </a>

            <a href="{{ route('admin.users') }}" 
            class="block bg-yellow-100 rounded-lg p-4 shadow hover:shadow-md transition-shadow cursor-pointer hover:bg-yellow-200">
                <h4 class="text-yellow-700 font-semibold mb-2">User Terdaftar</h4>
                <p class="text-2xl font-bold text-yellow-900">{{ \App\Models\User::count() }}</p>
            </a>
        </div>


            <!-- Tambahan tulisan pilih menu -->
            <p class="mt-12 text-center text-gray-600 font-medium text-lg">
                Pilih Menu untuk Akses Admin
            </p>

            <!-- Menu Buttons -->
            <div class="mt-4 flex flex-col sm:flex-row gap-6 justify-center">
                <a href="{{ route('admin.lokers') }}" 
                class="w-full sm:w-48 bg-indigo-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-indigo-700 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h11M3 6h11M3 14h7m4 0l4 4m0 0l-4 4m4-4H7" />
                    </svg>
                    Kelola Loker
                </a>
                <a href="{{ route('admin.users') }}" 
                class="w-full sm:w-48 bg-yellow-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-yellow-700 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9.969 9.969 0 0112 15c2.21 0 4.243.715 5.879 1.924M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Daftar User
                </a>
                <a href="{{ route('admin.riwayatPenitipan') }}" 
                class="w-full sm:w-48 bg-green-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-green-700 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 17l4 4 4-4m0-5V3m0 5H8" />
                    </svg>
                    Riwayat Penitipan
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeIn 0.8s ease forwards;
    }
</style>
@endsection
