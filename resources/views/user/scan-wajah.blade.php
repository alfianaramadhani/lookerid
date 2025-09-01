@extends('layouts.custom-app')

@section('content')
    <h1 class="text-xl font-bold mb-4">Scan Wajah</h1>

    <!-- Video camera -->
    <div class="flex justify-center">
        <video id="videoInput" width="720" height="560" autoplay muted style="border-radius: 10px;"></video>
    </div>
@endsection

@push('scripts')
    <!-- Load face-api.js dari CDN (versi UMD) -->
    <script defer src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>

    <!-- Tunggu DOM + face-api.js benar-benar siap -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const checkFaceApi = setInterval(() => {
                if (typeof faceapi !== 'undefined') {
                    clearInterval(checkFaceApi);

                    const video = document.getElementById('videoInput');

                    Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri('/models/tiny_face_detector_model'),
                        faceapi.nets.faceLandmark68Net.loadFromUri('/models/face_landmark_68_model'),
                        faceapi.nets.faceRecognitionNet.loadFromUri('/models/face_recognition_model')
                    ])
                    .then(startVideo)
                    .catch(err => console.error("Model load error:", err));

                    function startVideo() {
                        navigator.mediaDevices.getUserMedia({ video: true })
                            .then(stream => video.srcObject = stream)
                            .catch(err => console.error("Camera error:", err));
                    }

                    video.addEventListener('play', () => {
                        const canvas = faceapi.createCanvasFromMedia(video);
                        document.body.append(canvas);
                        const displaySize = { width: video.width, height: video.height };
                        faceapi.matchDimensions(canvas, displaySize);

                        setInterval(async () => {
                            const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                                .withFaceLandmarks().withFaceDescriptors();
                            canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
                            const resized = faceapi.resizeResults(detections, displaySize);
                            faceapi.draw.drawDetections(canvas, resized);
                            faceapi.draw.drawFaceLandmarks(canvas, resized);
                        }, 100);
                    });
                }
            }, 100); // cek setiap 100ms apakah faceapi sudah tersedia
        });
    </script>
@endpush

