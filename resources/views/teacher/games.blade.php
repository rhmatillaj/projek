
@extends('layouts.dashboard')

@section('title', 'Permainan')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Permainan Edukasi</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola permainan interaktif untuk mendukung proses belajar siswa.
            </p>
        </div>

        <button type="button"
            class="bg-brand hover:bg-green-700 text-white px-5 py-3 rounded-xl font-semibold">
            + Tambah Permainan
        </button>
    </section>

    {{-- Summary --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Total Permainan</p>
            <h2 class="text-3xl font-bold mt-2 text-gray-800">8</h2>
        </div>

        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Permainan Aktif</p>
            <h2 class="text-3xl font-bold mt-2 text-green-600">6</h2>
        </div>

        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Kategori</p>
            <h2 class="text-3xl font-bold mt-2 text-blue-600">4</h2>
        </div>
    </section>

    {{-- Search --}}
    <section class="bg-white rounded-card border border-gray-100 p-5">
        <div class="flex flex-col md:flex-row gap-3">
            <input type="search"
                placeholder="Cari permainan..."
                class="flex-1 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-200">

            <select class="border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-600">
                <option>Semua Kategori</option>
                <option>Mengenal Warna</option>
                <option>Mengenal Bentuk</option>
                <option>Berhitung</option>
                <option>Memori</option>
            </select>

            <select class="border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-600">
                <option>Semua Status</option>
                <option>Aktif</option>
                <option>Nonaktif</option>
            </select>
        </div>
    </section>

    {{-- Game List --}}
    @php
        $games = [
            [
                'title' => 'Tebak Warna',
                'category' => 'Mengenal Warna',
                'description' => 'Ajak siswa mengenali warna dasar melalui pilihan gambar.',
                'emoji' => '🎨',
                'level' => 'Mudah',
                'status' => 'Aktif',
                'color' => 'bg-pink-50',
            ],
            [
                'title' => 'Pasangkan Bentuk',
                'category' => 'Mengenal Bentuk',
                'description' => 'Latihan mencocokkan bentuk geometri sederhana.',
                'emoji' => '🔺',
                'level' => 'Mudah',
                'status' => 'Aktif',
                'color' => 'bg-blue-50',
            ],
            [
                'title' => 'Hitung Benda',
                'category' => 'Berhitung',
                'description' => 'Belajar menghitung benda dalam jumlah sederhana.',
                'emoji' => '🔢',
                'level' => 'Sedang',
                'status' => 'Aktif',
                'color' => 'bg-yellow-50',
            ],
            [
                'title' => 'Ingat Gambar',
                'category' => 'Memori',
                'description' => 'Melatih daya ingat dengan memasangkan gambar yang sama.',
                'emoji' => '🧠',
                'level' => 'Sedang',
                'status' => 'Aktif',
                'color' => 'bg-purple-50',
            ],
            [
                'title' => 'Kenali Hewan',
                'category' => 'Bahasa',
                'description' => 'Mengenali nama hewan melalui gambar dan suara.',
                'emoji' => '🐘',
                'level' => 'Mudah',
                'status' => 'Nonaktif',
                'color' => 'bg-green-50',
            ],
            [
                'title' => 'Pilih Buah',
                'category' => 'Bahasa',
                'description' => 'Mengenal berbagai buah melalui ilustrasi.',
                'emoji' => '🍎',
                'level' => 'Mudah',
                'status' => 'Aktif',
                'color' => 'bg-orange-50',
            ],
        ];
    @endphp

    <section>
        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-800">Daftar Permainan</h2>
            <p class="text-sm text-gray-500 mt-1">Permainan edukasi yang tersedia</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($games as $game)
                <article class="bg-white rounded-card border border-gray-100 shadow-sm overflow-hidden">

                    <div class="{{ $game['color'] }} h-40 flex items-center justify-center">
                        <span class="text-7xl" aria-hidden="true">{{ $game['emoji'] }}</span>
                    </div>

                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-brand bg-brand-light px-3 py-1 rounded-full">
                                {{ $game['category'] }}
                            </span>

                            <span class="text-xs font-medium {{ $game['status'] === 'Aktif' ? 'text-green-600' : 'text-gray-500' }}">
                                {{ $game['status'] }}
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-gray-800 mt-4">
                            {{ $game['title'] }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-2 min-h-12">
                            {{ $game['description'] }}
                        </p>

                        <p class="text-xs text-gray-500 mt-3">
                            Tingkat kesulitan: <strong>{{ $game['level'] }}</strong>
                        </p>

                        <div class="flex items-center gap-3 mt-5 pt-4 border-t border-gray-100">
                            <button type="button"
                                class="flex-1 text-sm font-semibold text-brand border border-brand rounded-xl py-2 hover:bg-brand-light">
                                Lihat Detail
                            </button>

                            <button type="button"
                                class="text-sm font-semibold text-gray-500 hover:text-brand">
                                Edit
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

</div>

@endsection
