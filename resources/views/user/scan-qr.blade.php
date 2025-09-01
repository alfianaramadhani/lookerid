@extends('layouts.custom-app')

@section('content')
<div class="py-10 flex justify-center">
    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md text-center">
        <h1 class="text-2xl font-bold text-gray-800 mb-3">📷 Scan QR Code</h1>
        <p class="text-gray-600 mb-6">Arahkan kamera ke QR Code untuk membuka loker.</p>

        <!-- Area kamera -->
        <div id="reader" class="mx-auto rounded-lg overflow-hidden shadow-md border border-gray-300" style="width: 320px;"></div>

        <p class="text-xs text-gray-500 mt-4">
            Pastikan browser Anda memiliki izin akses kamera.
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        alert('Browser Anda tidak mendukung akses kamera.');
        return;
    }

    const html5QrCode = new Html5Qrcode("reader");

    const qrCodeSuccessCallback = (decodedText) => {
        console.log(`QR Code detected: ${decodedText}`);
        html5QrCode.stop().then(() => {
            // Redirect ke route untuk validasi QR
            window.location.href = decodedText;w
        }).catch(err => console.error('Stop error:', err));
    };

    const config = { fps: 10, qrbox: { width: 250, height: 250 } };

    Html5Qrcode.getCameras().then(cameras => {
        if (cameras && cameras.length) {
            html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback);
        } else {
            alert("Kamera tidak ditemukan.");
        }
    }).catch(err => {
        console.error("Camera error:", err);
        alert("Gagal mengakses kamera. Periksa izin browser Anda.");
    });
});
</script>
@endpush
