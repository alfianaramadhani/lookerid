@extends('layouts.custom-app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-center">Invoice Penitipan Loker</h1>

    <div class="mb-4">
        <p><strong>No. Invoice:</strong> INV-{{ $session->id }}</p>
        <p><strong>Tanggal:</strong> {{ $session->start_time->format('d-m-Y H:i') }}</p>
        <p><strong>Nama User:</strong> {{ $session->user->name }}</p>
        <p><strong>Email:</strong> {{ $session->user->email }}</p>
        <p><strong>Loker:</strong> {{ $session->loker->kode_loker }}</p>
        <p><strong>Status Pembayaran:</strong>
            @if($payment->status === 'settlement')
                <span class="text-green-600 font-bold">LUNAS</span>
            @elseif($payment->status === 'pending')
                <span class="text-yellow-600 font-bold">MENUNGGU</span>
            @else
                <span class="text-red-600 font-bold">{{ strtoupper($payment->status) }}</span>
            @endif
        </p>
    </div>

    <table class="w-full border border-gray-300 mb-4">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">Deskripsi</th>
                <th class="border px-4 py-2">Durasi</th>
                <th class="border px-4 py-2">Biaya</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="border px-4 py-2">Penitipan Loker</td>
                <td class="border px-4 py-2">
                    {{ $session->durasi }} menit
                </td>
                <td class="border px-4 py-2">Rp {{ number_format($session->biaya, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="text-right font-bold text-lg">
        Total: Rp {{ number_format($session->biaya, 0, ',', '.') }}
    </div>

    <div class="mt-6 flex justify-center space-x-4">
        {{-- tombol download PDF --}}
        <a href="{{ route('user.invoice.download', $session->id) }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Download PDF
        </a>

        {{-- tombol kembali --}}
        <a href="{{ route('user.dashboard') }}" 
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection

