<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Santri</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) <!-- Pastikan Vite aktif -->
</head>
<body class="bg-green-50 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

    <div class="w-full max-w-md bg-white border border-green-100 rounded-xl shadow-lg px-6 py-8">
        <!-- Judul -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-green-800">Formulir Pendaftaran</h1>
            <p class="text-sm text-green-600 mt-1">Silakan lengkapi data untuk mendaftar</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Nama Lengkap')" class="text-green-800" />
                <x-text-input id="name" class="block mt-1 w-full border-green-300 focus:border-green-500 focus:ring-green-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500" />
            </div>

            <!-- Email -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" class="text-green-800" />
                <x-text-input id="email" class="block mt-1 w-full border-green-300 focus:border-green-500 focus:ring-green-500" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" class="text-green-800" />
                <x-text-input id="password" class="block mt-1 w-full border-green-300 focus:border-green-500 focus:ring-green-500" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-green-800" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full border-green-300 focus:border-green-500 focus:ring-green-500" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500" />
            </div>

            <!-- Aksi -->
            <div class="flex items-center justify-between mt-6">
                <a class="underline text-sm text-green-600 hover:text-green-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500" href="{{ route('login') }}">
                    {{ __('Sudah punya akun?') }}
                </a>

                <x-primary-button class="bg-green-600 hover:bg-green-700 focus:ring-green-500">
                    {{ __('Daftar') }}
                </x-primary-button>
            </div>
        </form>
    </div>

</body>
</html>
