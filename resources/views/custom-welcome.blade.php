<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'LockerApp') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
            <a href="/" class="flex items-center space-x-2">
                <img src="{{ asset('images/looker-id.jpg') }}" alt="Logo" class="h-12 w-auto object-contain rounded-full">
                <span class="ml-2 text-lg font-semibold text-gray-800">Looker.id</span>
            </a>
            <div>
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 px-4 font-medium">Login</a>
                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">Register</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-24 pb-16 bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Looker.id</h1>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Sistem Penitipan Barang Cerdas</h2>
            <p class="text-lg mb-6">Nikmati kemudahan dan keamanan penitipan barang dengan teknologi QR Code dan IoT.</p>
            <div class="space-x-4">
                <a href="{{ route('login') }}" class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100">
                    Mulai Sekarang
                </a>
                <a href="#fitur" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold px-6 py-3 rounded-lg shadow">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-16 bg-gray-100">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Kenapa Pilih Looker.id?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <div class="text-5xl mb-4">🔒</div>
                    <h3 class="text-xl font-semibold mb-2">Keamanan Terjamin</h3>
                    <p class="text-gray-600 text-sm">Akses loker dengan QR Code unik dan teknologi enkripsi.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <div class="text-5xl mb-4">⚡</div>
                    <h3 class="text-xl font-semibold mb-2">Cepat & Praktis</h3>
                    <p class="text-gray-600 text-sm">Buka dan tutup loker hanya dalam hitungan detik.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <div class="text-5xl mb-4">🌐</div>
                    <h3 class="text-xl font-semibold mb-2">Terintegrasi IoT</h3>
                    <p class="text-gray-600 text-sm">Pantau status loker secara real-time melalui platform.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white py-6 text-center text-gray-500 text-sm border-t">
        &copy; {{ date('Y') }} looker.id. Semua hak dilindungi.
</footer>

</body>
</html>
