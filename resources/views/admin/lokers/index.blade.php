@extends('layouts.custom-app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Daftar Loker</h1>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="border px-4 py-2">Kode Loker</th>
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">QR Code</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lokers as $loker)
            <tr>
                <td class="border px-4 py-2">{{ $loker->kode_loker }}</td>
                <td class="border px-4 py-2">{{ ucfirst($loker->status) }}</td>
                <td class="border px-4 py-2">
                    @if($loker->qr_token)
                        {!! QrCode::size(100)->generate(url('/buka-loker?id=' . $loker->id . '&token=' . $loker->qr_token)) !!}
                        <div class="text-xs mt-2">
                            Expired: {{ $loker->token_expired_at->format('H:i:s') }}
                        </div>
                    @else
                        <span class="text-gray-400">Belum ada</span>
                    @endif
                </td>
                <td class="border px-4 py-2 text-center">
                    <form action="{{ route('admin.generateQR', $loker->id) }}" method="POST">
                        @csrf
                        <button class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded-lg shadow-md">
                            Generate QR
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
