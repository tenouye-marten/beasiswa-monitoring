<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-gray-100">

<div class="min-h-screen grid lg:grid-cols-2">

  {{-- Kiri --}}
<div
    class="hidden lg:flex relative flex-col justify-between p-16 text-white bg-cover bg-center"
    style="background-image:url('{{ asset('images/mahasiswa-papua.png') }}');">

    {{-- Overlay --}}
    <div class="absolute inset-0 bg-gradient-to-br from-blue-950/90 via-blue-900/80 to-blue-700/70"></div>

    {{-- Content --}}
    <div class="relative z-10">

        <img
            src="{{ asset('images/logo.png') }}"
            class="w-20 mb-8">

        <h1 class="text-5xl font-bold leading-tight">

            SISTEM MONITORING

            <br>

            BANTUAN STUDI

            <br>

            AKHIR MAHASISWA

        </h1>

        <p class="mt-4 text-2xl font-semibold text-yellow-300">

            Kabupaten Mamberamo Tengah

        </p>

        <div class="w-20 h-1 mt-6 bg-yellow-400 rounded-full"></div>

        <p class="mt-8 max-w-lg text-lg leading-8 text-gray-100">

            Sistem Monitoring Bantuan Studi Akhir Mahasiswa
            Kabupaten Mamberamo Tengah untuk mengelola,
            memonitor, dan melaporkan penggunaan dana bantuan
            secara efektif, transparan, dan akuntabel.

        </p>

    </div>

    {{-- Footer --}}
    <div class="relative z-10">

        <div class="inline-flex items-center rounded-2xl bg-white/15 backdrop-blur-md px-6 py-4">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-10 h-10 mr-4 text-yellow-300"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 14l9-5-9-5-9 5 9 5zm0 0v6"/>

            </svg>

            <div>

                <p class="font-semibold">

                    Pendidikan adalah investasi terbaik

                </p>

                <p class="text-sm text-gray-200">

                    Untuk masa depan Papua yang lebih baik.

                </p>

            </div>

        </div>

    </div>

</div>

    {{-- Kanan --}}
    <div class="flex items-center justify-center bg-gray-50 relative">

        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:16px_16px] opacity-60"></div>

        <div class="w-full max-w-md p-10 bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative z-10 border border-gray-100">

            <div class="text-center mb-10">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    Selamat Datang
                </h2>
                <p class="text-gray-500 mt-2">
                    Silakan masuk ke akun Anda.
                </p>
            </div>

            <x-auth-session-status
                class="mb-4"
                :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">

                @csrf

                <div>

                    <x-input-label value="Alamat Email" class="text-gray-700 font-semibold mb-1.5"/>
                    
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                        </div>
                        <x-text-input
                            name="email"
                            type="email"
                            class="w-full pl-10 py-3 rounded-xl border-gray-200 focus:border-blue-600 focus:ring focus:ring-blue-600/20 transition-all bg-gray-50 focus:bg-white"
                            :value="old('email')"
                            placeholder="nama@email.com"
                            required
                            autofocus/>
                    </div>

                    <x-input-error :messages="$errors->get('email')" class="mt-2"/>

                </div>

                <div>

                    <x-input-label value="Kata Sandi" class="text-gray-700 font-semibold mb-1.5"/>
                    
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <x-text-input
                            name="password"
                            type="password"
                            class="w-full pl-10 py-3 rounded-xl border-gray-200 focus:border-blue-600 focus:ring focus:ring-blue-600/20 transition-all bg-gray-50 focus:bg-white"
                            placeholder="••••••••"
                            required/>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-2"/>

                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center text-sm cursor-pointer group">
                        <input
                            type="checkbox"
                            name="remember"
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-600 w-4 h-4 transition">
                        <span class="ml-2 text-gray-600 group-hover:text-gray-900 transition">
                            Ingat Saya
                        </span>
                    </label>
                    <a href="#" class="text-sm font-semibold text-blue-600 hover:text-blue-700 transition">Lupa sandi?</a>
                </div>

                <button
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white rounded-xl py-3.5 font-bold shadow-lg shadow-blue-600/30 transform hover:-translate-y-0.5 transition duration-200">
                    Masuk ke Sistem
                </button>

            </form>

        </div>

    </div>

</div>

</body>

</html>