@extends('layouts.custom-app')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6 text-center">
        @if ($status == 'invalid')
            <h1 class="text-red-600 text-2xl font-bold mb-4">❌ QR Tidak Valid</h1>
            <p>Silakan minta QR baru dari admin.</p>
        @elseif ($status == 'expired')
            <h1 class="text-yellow-600 text-2xl font-bold mb-4">⚠️ QR Sudah Expired</h1>
            <p>Silakan minta QR baru dari admin.</p>
        @elseif ($status == 'open')
            <h1 class="text-green-600 text-2xl font-bold mb-4">✅ Loker Berhasil Dibuka</h1>
            <p>Anda dapat mengambil barang Anda sekarang.</p>
            <form method="POST" action="{{ route('lokers.close', $loker->id) }}" class="mt-4">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Tutup Loker
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
