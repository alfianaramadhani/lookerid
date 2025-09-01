@extends('layouts.custom-app')

@section('content')
<div class="max-w-lg mx-auto mt-12 bg-white rounded-xl shadow-lg p-6 text-center">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Pembayaran</h2>
    <p class="text-gray-600 mb-6">Silakan selesaikan pembayaran untuk pesanan Anda.</p>

    <div class="bg-gray-100 rounded-lg p-4 mb-6">
        <span class="text-lg font-semibold text-gray-700">Total Pembayaran:</span>
        <p class="text-3xl font-bold text-green-600 mt-2">
            Rp {{ number_format($biaya, 0, ',', '.') }}
        </p>
    </div>

    <button id="pay-button"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 ease-in-out shadow-md">
        💳 Bayar Sekarang
    </button>
</div>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Midtrans Script --}}
<script type="text/javascript"
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script>
document.getElementById('pay-button').addEventListener('click', function () {
    window.snap.pay('{{ $snapToken }}', {
        onSuccess: function(result){
            window.location = "{{ route('payment.finish') }}?order_id={{ $orderId }}";
        },
        onPending: function(result){
            window.location = "{{ route('payment.finish') }}?order_id={{ $orderId }}";
        },
        onError: function(result){
            window.location = "{{ route('payment.finish') }}?order_id={{ $orderId }}";
        },
        onClose: function(){
            Swal.fire({
                title: 'Pembayaran dibatalkan',
                text: 'Anda menutup popup tanpa menyelesaikan pembayaran.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        }
    });
});
</script>
@endsection
