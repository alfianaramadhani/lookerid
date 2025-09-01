@extends('layouts.custom-app')

@section('content')
<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold mb-4">Verifikasi Wajah</h1>

    <div class="flex justify-center">
        <video id="videoInput" width="320px" autoplay muted class="mx-auto rounded-lg overflow-hidden shadow-md border border-gray-300"></video>
    </div>

    <div class="flex justify-center mt-4">
        <button id="captureBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
            Verifikasi Wajah
        </button>
    </div>
</div>

<!-- Loading overlay -->
<div id="loading" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999; flex-direction:column; justify-content:center; align-items:center; color:white; font-size:18px;">
    <div class="spinner" style="border:4px solid rgba(255,255,255,0.3); border-top:4px solid white; border-radius:50%; width:50px; height:50px; animation:spin 1s linear infinite;"></div>
    <p class="mt-4">⏳ Wajah sedang diverifikasi, mohon tunggu...</p>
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
    const verifyBtn = document.getElementById('captureBtn');
    const loadingOverlay = document.getElementById('loading');

    function showLoading() {
        loadingOverlay.style.display = 'flex';
    }

    function hideLoading() {
        loadingOverlay.style.display = 'none';
    }

    async function startVideo() {
        const stream = await navigator.mediaDevices.getUserMedia({ video: true });
        video.srcObject = stream;
    }

    // async function loadModels() {
    //     // //localhost
    //     // await faceapi.nets.tinyFaceDetector.loadFromUri('/models/tiny_face_detector_model');
    //     // await faceapi.nets.faceLandmark68Net.loadFromUri('/models/face_landmark_68_model');
    //     // await faceapi.nets.faceRecognitionNet.loadFromUri('/models/face_recognition_model');

    //     //ngrok
    //     await faceapi.nets.tinyFaceDetector.loadFromUri("{{ asset('models/tiny_face_detector_model') }}");
    //     await faceapi.nets.faceLandmark68Net.loadFromUri("{{ asset('models/face_landmark_68_model') }}");
    //     await faceapi.nets.faceRecognitionNet.loadFromUri("{{ asset('models/face_recognition_model') }}");
    // }

    async function loadModels() {
        try {
            await faceapi.nets.tinyFaceDetector.loadFromUri('/models/tiny_face_detector_model');
            await faceapi.nets.faceLandmark68Net.loadFromUri('/models/face_landmark_68_model');
            await faceapi.nets.faceRecognitionNet.loadFromUri('/models/face_recognition_model');
            console.log("✅ Semua model berhasil dimuat");
        } catch (error) {
            console.error("❌ Error load model:", error);
        }
    }

    async function fetchStoredDescriptor() {
        const response = await fetch('/get-face-descriptor');
        const data = await response.json();
        return new Float32Array(Object.values(data.descriptor));
    }

    async function bukaLokerViaWajah() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
            const res = await fetch("{{ route('loker.buka.wajah') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            });

            const data = await res.json();

            hideLoading(); // pastikan loading hilang setelah API selesai

            if (res.ok && data.success) {
                Swal.fire('Berhasil', data.message, 'success').then(() => {
                    window.location.href = "{{ route('user.lokers') }}";
                });
            } else {
                Swal.fire('Gagal', data.message || 'Tidak dapat membuka loker.', 'error');
            }
        } catch (err) {
            hideLoading();
            console.error('Request error:', err);
            Swal.fire('Error', 'Terjadi kesalahan jaringan.', 'error');
        }
    }

    async function verifyFace() {
        showLoading(); // Loading muncul tepat saat tombol diklik

        const detection = await faceapi
            .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
            .withFaceLandmarks()
            .withFaceDescriptor();

        if (!detection) {
            hideLoading();
            Swal.fire('Gagal', 'Wajah tidak terdeteksi. Coba lagi.', 'error');
            return;
        }

        const descriptorFromVideo = detection.descriptor;
        const storedDescriptor = await fetchStoredDescriptor();
        const distance = faceapi.euclideanDistance(descriptorFromVideo, storedDescriptor);

        if (distance < 0.6) {
            bukaLokerViaWajah();
        } else {
            hideLoading();
            Swal.fire('Gagal', 'Wajah tidak dikenali. Akses ditolak.', 'error');
        }
    }

    loadModels()
        .then(startVideo)
        .catch(err => {
            console.error('Gagal load model:', err);
            Swal.fire('Error', 'Gagal memuat model face-api.js', 'error');
        });

    verifyBtn.addEventListener('click', verifyFace);
});
</script>
@endpush
