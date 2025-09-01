<!-- resources/views/auth/register.blade.php -->
<x-guest-layout>
    <!-- Session status (opsional) -->
    <x-auth-session-status class="mb-3 text-sm text-green-600" :status="session('status')" />

    <!-- Validation errors (fallback tanpa komponen khusus) -->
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

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="block text-gray-700 text-sm mb-1">Nama</label>
            <input id="name" name="name" type="text" required autofocus autocomplete="name"
                value="{{ old('name') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
            @if($errors->has('name'))
                <p class="mt-1 text-xs text-red-600">{{ $errors->first('name') }}</p>
            @endif
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="block text-gray-700 text-sm mb-1">Email</label>
            <input id="email" name="email" type="email" required autocomplete="username"
                value="{{ old('email') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
            @if($errors->has('email'))
                <p class="mt-1 text-xs text-red-600">{{ $errors->first('email') }}</p>
            @endif
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="block text-gray-700 text-sm mb-1">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
            @if($errors->has('password'))
                <p class="mt-1 text-xs text-red-600">{{ $errors->first('password') }}</p>
            @endif
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="block text-gray-700 text-sm mb-1">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
            @if($errors->has('password_confirmation'))
                <p class="mt-1 text-xs text-red-600">{{ $errors->first('password_confirmation') }}</p>
            @endif
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:underline">
                Sudah punya akun?
            </a>

            <button type="submit"
                class="ml-3 bg-blue-600 text-white py-2 px-4 rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                Daftar
            </button>
        </div>
    </form>
</x-guest-layout>
