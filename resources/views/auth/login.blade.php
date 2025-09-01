<!-- resources/views/auth/login.blade.php -->
<x-guest-layout>
    <!-- Tampilkan status session (opsional) -->
    <x-auth-session-status class="mb-3 text-sm text-green-600" :status="session('status')" />

    <!-- Validation Errors (tanpa komponen khusus) -->
    @if ($errors->any())
        <div class="mb-3">
            <div class="text-sm font-medium text-red-600">Ada beberapa kesalahan:</div>
            <ul class="mt-1 list-disc list-inside text-xs text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Login -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="block text-gray-700 text-sm mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="block text-gray-700 text-sm mb-1">Password</label>
            <input id="password" type="password" name="password" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
        </div>

        <!-- Remember + Forgot -->
        <div class="flex items-center justify-between mb-4 text-sm">
            <label class="flex items-center text-gray-600">
                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 text-blue-600 rounded border-gray-300" />
                <span class="ml-2 text-sm">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline text-sm">
                    Lupa password?
                </a>
            @endif
        </div>

        <!-- Button -->
        <button type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold text-sm hover:bg-blue-700 transition">
            Masuk
        </button>
    </form>

    <!-- Divider kecil + link register -->
    <div class="mt-4">
        <div class="flex items-center my-3">
            <div class="flex-1 h-px bg-gray-200"></div>
            <div class="px-3 text-xs text-gray-400">atau</div>
            <div class="flex-1 h-px bg-gray-200"></div>
        </div>

        <p class="text-center text-xs text-gray-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-600 font-medium">Daftar sekarang</a>
        </p>
    </div>
</x-guest-layout>
