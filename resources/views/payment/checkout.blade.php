@extends('layouts.custom-app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-4">Checkout Pembayaran</h1>

    <p class="mb-2">Kode Loker: <strong>{{ $penitipan->loker->kode_loker ?? 'Loker #'.$penitipan->loker_id }}</strong></p>
    <p class="mb-2">Biaya: <strong>Rp {{ number_format($penitipan->biaya, 0, ',', '.') }}</strong></p>

    <form id="payment-form" action="{{ route('payment.create', $penitipan->id) }}" method="POST">
        @csrf
        <button type="submit" 
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Bayar Sekarang
        </button>
    </form>
</div>

{{-- Midtrans JS --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('payment-form');
    const button = form.querySelector('button');

    button.addEventListener('click', function(e){
        e.preventDefault(); // cegah reload halaman

        button.disabled = true; // biar gak double klik

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if(!data.snapToken){
                alert('Gagal membuat Snap Token!');
                button.disabled = false;
                return;
            }

            snap.pay(data.snapToken, {
                onSuccess: function(result){
                    window.location.href = "{{ route('user.invoice.show', $penitipan->id) }}";
                },
                onPending: function(result){
                    alert("Menunggu pembayaran...");
                },
                onError: function(result){
                    alert("Pembayaran gagal!");
                    button.disabled = false;
                }
            });
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan server.');
            button.disabled = false;
        });
    });
});
</script>

@endsection
