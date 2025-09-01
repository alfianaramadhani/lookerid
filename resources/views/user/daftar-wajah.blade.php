@extends('layouts.custom-app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6 text-center">Daftar Wajah</h1>

    <!-- Video Stream -->
    <div class="flex justify-center">
        <video id="videoInput" width="320" autoplay muted 
            class="rounded-lg shadow-lg border border-gray-300"></video>
    </div>

    <!-- Tombol Ambil Wajah -->
    <div class="flex justify-center mt-4">
        <button id="captureBtn" 
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg">
            Ambil Wajah
        </button>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999; flex-direction:column; justify-content:center; align-items:center; color:white; font-size:18px;">
    <div class="spinner" style="border:4px solid rgba(255,255,255,0.3); border-top:4px solid white; border-radius:50%; width:50px; height:50px; animation:spin 1s linear infinite;"></div>
    <p class="mt-4">⏳ Menyimpan wajah, mohon tunggu...</p>
</div>

<style>
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endsection

@push('scripts')
<!-- CDN untuk face-api.js -->
<script defer src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const video = document.getElementById('videoInput');
    const captureBtn = document.getElementById('captureBtn');
    const loadingOverlay = document.getElementById('loadingOverlay');

    function showLoading() {
        loadingOverlay.style.display = 'flex';
    }

    function hideLoading() {
        loadingOverlay.style.display = 'none';
    }

    // Load models
    Promise.all([
        faceapi.nets.tinyFaceDetector.loadFromUri('/models/tiny_face_detector_model'),
        faceapi.nets.faceLandmark68Net.loadFromUri('/models/face_landmark_68_model'),
        faceapi.nets.faceRecognitionNet.loadFromUri('/models/face_recognition_model')
    ])
    .then(startVideo)
    .catch(err => console.error("Model load error:", err));

    // Start camera
    function startVideo() {
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => video.srcObject = stream)
            .catch(err => console.error("Camera error:", err));
    }

    // Capture face and send to backend
    captureBtn.addEventListener('click', async () => {
        showLoading();

        const detection = await faceapi
            .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
            .withFaceLandmarks()
            .withFaceDescriptor();

        if (!detection) {
            hideLoading();
            Swal.fire('Gagal', 'Wajah tidak terdeteksi. Coba lagi.', 'error');
            return;
        }

        const descriptor = Array.from(detection.descriptor);

        fetch('/save-face-descriptor', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ descriptor })
        })
        .then(res => {
            if (!res.ok) throw new Error("Gagal menyimpan wajah");
            return res.json();
        })
        .then(() => {
            // langsung redirect ke halaman verifikasi wajah sesuai route
            window.location.href = '/user/verifikasi-wajah';
        })
        .catch(err => {
            console.error("Error:", err);
            hideLoading();
            Swal.fire('Error', 'Terjadi kesalahan saat menyimpan wajah.', 'error');
        });
    });
});
</script>
@endpush
