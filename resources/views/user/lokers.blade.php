@extends('layouts.custom-app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Manajemen Loker</h1>

    <!-- Tombol Scan QR -->
    <div class="mb-4 space-x-2">
        <a href="{{ route('lokers.scan') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            📷 Scan QR untuk Buka Loker
        </a>
        <a href="{{ route('user.verifikasi.wajah') }}" 
           class="bg-purple-600 text-white px-4 py-2 rounded-lg shadow hover:bg-purple-700 transition">
            👤 Verifikasi Wajah untuk Buka Loker
        </a>
    </div>

    <!-- Daftar Loker -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Daftar Loker Anda</h2>
        @if($lokers->isEmpty())
            <p class="text-gray-600">Belum ada loker yang Anda akses.</p>
        @else
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Kode Loker</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lokers as $loker)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $loker->kode_loker ?? 'Loker #'.$loker->id }}</td>
                        <td class="px-4 py-2 capitalize">
                            @if($loker->status === 'terbuka')
                                <span class="text-green-600 font-semibold">Terbuka</span>
                            @else
                                <span class="text-red-600 font-semibold">Tertutup</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-center space-x-2">
                            @if($loker->status === 'terbuka')
                                <p class="text-sm text-green-700 font-semibold">Sudah terbuka untuk Anda</p>
                                
                                {{-- Tombol Mulai Penitipan --}}
                                <form action="{{ route('lokers.mulai', $loker->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" 
                                        class="bg-yellow-500 text-white px-3 py-1 rounded-lg hover:bg-yellow-600">
                                        Mulai Penitipan
                                    </button>
                                </form>

                                {{-- Tombol Lepaskan Loker --}}
                                @if($loker->usage_status === 'in_use' && $loker->user_id === auth()->id())
                                <form action="{{ route('lokers.release', $loker->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" 
                                        class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700" 
                                        onclick="return confirm('Yakin ingin melepas loker ini?')">
                                        Lepaskan Loker
                                    </button>
                                </form>
                                @endif

                            @else
                                {{-- Tombol Akhiri Penitipan --}}
                                <form action="{{ route('lokers.akhiri', $loker->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" 
                                        class="bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700"
                                        onclick="return confirm('Yakin ingin mengakhiri sesi penitipan ini?')">
                                        Akhiri Penitipan
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <!-- Sesi Penitipan Aktif -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Sesi Penitipan Aktif</h2>
        @if($sessions->isEmpty())
            <p class="text-gray-600">Tidak ada sesi penitipan aktif.</p>
        @else
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Kode Loker</th>
                        <th class="px-4 py-2 text-left">Mulai</th>
                        <th class="px-4 py-2 text-left">Durasi (Real-Time)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $session)
                    @php
                        $startTimestamp = \Carbon\Carbon::parse($session->start_time)->timestamp;
                    @endphp
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $session->loker->kode_loker }}</td>
                        <td class="px-4 py-2">{{ $session->start_time->format('d M Y H:i') }}</td>
                        <td class="px-4 py-2">
                            <span class="durasi-waktu text-blue-600 font-semibold"
                                  data-start="{{ $startTimestamp }}">
                                00 : 00 : 00
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

{{-- Script Hitung Durasi --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    function updateDurasi() {
        document.querySelectorAll('.durasi-waktu').forEach(function (el) {
            let startTimestamp = parseInt(el.getAttribute('data-start')) * 1000;
            let now = new Date().getTime();
            let diff = Math.floor((now - startTimestamp) / 1000);

            let jam = Math.floor(diff / 3600);
            let menit = Math.floor((diff % 3600) / 60);
            let detik = diff % 60;

            el.textContent =
                String(jam).padStart(2, '0') + " : " +
                String(menit).padStart(2, '0') + " : " +
                String(detik).padStart(2, '0');
        });
    }
    setInterval(updateDurasi, 1000);
    updateDurasi();
});
</script>
@endsection
