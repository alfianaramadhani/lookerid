@extends('layouts.custom-app')

@section('content')
<div class="p-6 bg-white shadow rounded text-center">
    <h2 class="text-xl font-bold mb-4">QR Code untuk Loker: {{ $loker->kode_loker }}</h2>
    <p class="mb-4">Berlaku sampai: {{ $loker->token_expired_at }}</p>
    
    <div class="flex justify-center">
        {!! QrCode::size(250)->generate($qrUrl) !!}
    </div>

    <p class="mt-4 text-gray-600 break-words">{{ $qrUrl }}</p>
</div>
@endsection
