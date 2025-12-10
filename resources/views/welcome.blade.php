<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-g">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>E-Voting BEM Amikom Purwokerto</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">

            {{-- Tombol Login/Register atau Dasbor di Pojok Kanan Atas --}}
            <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                @auth
                    <a href="{{ route('redirect') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</a>
                    @endif
                @endauth
            </div>

            {{-- Konten Utama di Tengah Halaman --}}
            <div class="max-w-7xl mx-auto p-6 lg:p-8">
                <div class="flex justify-center">
                    {{-- Ganti dengan logo Anda sendiri jika ada, atau hapus baris ini --}}
                    <svg class="h-16 w-auto bg-gray-100 dark:bg-gray-900" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.0625 9.25L14.25 12.0625L22.1875 20L6.75 20L6.75 24.5L22.1875 24.5L14.25 32.4375L17.0625 35.25L30.3125 22.25L17.0625 9.25Z" fill="#F87171"></path>
                        <path d="M34.5 9.25L34.5 35.25L39 35.25L39 9.25L34.5 9.25Z" fill="#F87171"></path>
                    </svg>
                </div>

                <div class="mt-8 text-center">
                    <h1 class="text-3xl md:text-5xl font-extrabold text-gray-800 dark:text-white">WEB E-VOTING</h1>
                    <p class="mt-4 text-lg md:text-xl text-gray-600 dark:text-gray-400">
                        Pemilihan Ketua dan Wakil Ketua BEM Universitas Amikom Purwokerto
                    </p>
                </div>

                <div class="mt-10 flex justify-center gap-4">
                    @auth
                        <a href="{{ route('redirect') }}" class="inline-block rounded-md bg-indigo-600 px-6 py-3 text-lg font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            Masuk ke Dasbor
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-block rounded-md bg-indigo-600 px-6 py-3 text-lg font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-block rounded-md bg-white px-6 py-3 text-lg font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </body>
</html>