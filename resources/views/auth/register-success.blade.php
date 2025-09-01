<x-guest-layout>
    <!-- Session status (opsional) -->
    @if(session('success'))
        <x-auth-session-status class="mb-3 text-sm text-green-600" :status="session('success')" />
    @endif

    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md mt-16">
        <h2 class="text-2xl font-bold mb-4 text-center text-green-700">🎉 Registrasi Berhasil!</h2>
        <p class="mb-8 text-gray-700 text-center text-sm">
            Terima kasih telah mendaftar. Silakan login untuk mulai menggunakan aplikasi.
        </p>

        <div class="flex justify-center space-x-4">
            <a href="{{ route('login') }}"
            class="flex items-center justify-center gap-2 bg-blue-600 text-white py-2 px-5 min-w-[120px] rounded-lg text-sm font-semibold hover:bg-blue-700 transition whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
                Login Sekarang
            </a>

            <a href="{{ url('/') }}"
            class="flex items-center justify-center gap-2 border border-blue-600 text-blue-600 py-2 px-5 rounded-lg text-sm font-semibold hover:bg-blue-50 transition max-w-[220px] whitespace-normal">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>

        </div>

    </div>
</x-guest-layout>
