<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dasbor Pemilih') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">

                    {{-- Judul Utama Halaman --}}
                    <div class="text-center mb-8">
                        <h1 class="text-2xl md:text-4xl font-bold text-gray-800 dark:text-white">
                            PEMILIHAN KETUA DAN WAKIL KETUA BEM
                        </h1>
                        <p class="text-lg md:text-xl text-gray-600 dark:text-gray-400">
                            UNIVERSITAS AMIKOM PURWOKERTO TAHUN 2025/2026
                        </p>
                    </div>

                    {{-- Kondisi jika akun belum divalidasi --}}
                    @if(Auth::user()->validasi != 'Tervalidasi')
                        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 mb-6 rounded-md" role="alert">
                            <p class="font-bold">Akun Belum Terverifikasi</p>
                            <p>Akun Anda sedang dalam proses verifikasi oleh panitia. Anda baru dapat memilih setelah akun Anda tervalidasi.</p>
                        </div>
                    
                    {{-- Kondisi jika sudah memilih --}}
                    @elseif(Auth::user()->has_voted)
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-md" role="alert">
                            <p class="font-bold">Terima Kasih!</p>
                            <p>Anda sudah menggunakan hak suara Anda dalam pemilihan ini. Hasil akan diumumkan sesuai jadwal.</p>
                        </div>

                    {{-- Tampilan Utama Jika Bisa Memilih --}}
                    @else
                        <p class="text-center text-gray-600 dark:text-gray-400 mb-8">Silakan gunakan hak suara Anda dengan memilih salah satu kandidat di bawah ini secara bijak.</p>

                        {{-- Grid untuk Kandidat --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            @forelse ($kandidat as $item)
                                <div class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-300 shadow-md">
                                    <img src="{{ asset('storage/foto_kandidat/' . $item->foto) }}" alt="Foto {{ $item->nama_ketua }}" class="w-32 h-32 object-cover rounded-full mx-auto mb-4 border-4 border-white dark:border-gray-600 shadow-lg">
                                    <h3 class="text-xl font-bold dark:text-white">{{ $item->nama_ketua }} &amp; {{ $item->nama_wakil }}</h3>
                                    <p class="text-gray-500 dark:text-gray-400 mb-3">Nomor Urut {{ $item->nomor_urut }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 italic mb-4 h-20 overflow-auto">"{{ $item->visi_misi }}"</p>
                                    
                                    <form action="{{ route('vote', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-50">
                                            Pilih Kandidat Ini
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <p class="col-span-full text-center text-gray-500 dark:text-gray-400">Belum ada kandidat yang terdaftar saat ini.</p>
                            @endforelse
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>