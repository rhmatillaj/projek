
@extends('layouts.admin')

@section('title', 'Manajemen Permainan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-text">Manajemen Permainan</h1>
            <p class="text-muted mt-1">
                Kelola permainan edukasi untuk siswa TemanBelajar.
            </p>
        </div>

        <button type="button"
            class="bg-admin hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold">
            + Tambah Permainan
        </button>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-card p-5 shadow-sm">
            <p class="text-sm text-muted">Total Permainan</p>
            <h2 class="text-3xl font-bold text-text mt-2">5</h2>
        </div>

        <div class="bg-white rounded-card p-5 shadow-sm">
            <p class="text-sm text-muted">Permainan Aktif</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">5</h2>
        </div>

        <div class="bg-white rounded-card p-5 shadow-sm">
            <p class="text-sm text-muted">Permainan Nonaktif</p>
            <h2 class="text-3xl font-bold text-orange-500 mt-2">0</h2>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-card shadow-sm p-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-text">Daftar Permainan</h2>
                <p class="text-sm text-muted mt-1">
                    Lima permainan edukasi yang tersedia.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text"
                    placeholder="Cari permainan..."
                    class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-admin focus:outline-none">

                <select class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                    <option value="">Semua Status</option>
                    <option>Aktif</option>
                    <option>Nonaktif</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Kartu Permainan --}}
    @php
        $games = [
            [
                'name' => 'Ayo Duduk',
                'description' => 'Mengenalkan kebiasaan duduk dengan tenang dan mengikuti instruksi sederhana.',
                'category' => 'Kemandirian',
                'level' => 'Pemula',
                'status' => 'Aktif',
                'icon' => '🪑',
            ],
            [
                'name' => 'Kenali Benda',
                'description' => 'Mengenalkan berbagai benda yang sering dijumpai dalam kehidupan sehari-hari.',
                'category' => 'Pengenalan Benda',
                'level' => 'Pemula',
                'status' => 'Aktif',
                'icon' => '🧸',
            ],
            [
                'name' => 'Mengenal Warna',
                'description' => 'Melatih kemampuan mengenali dan membedakan warna dasar.',
                'category' => 'Pengenalan Warna',
                'level' => 'Pemula',
                'status' => 'Aktif',
                'icon' => '🎨',
            ],
            [
                'name' => 'Rutinitas Sehari-hari',
                'description' => 'Mengenalkan urutan kegiatan sederhana dalam kehidupan sehari-hari.',
                'category' => 'Aktivitas Harian',
                'level' => 'Menengah',
                'status' => 'Aktif',
                'icon' => '🪥',
            ],
            [
                'name' => 'Cocokkan Gambar',
                'description' => 'Melatih kemampuan mencocokkan gambar yang memiliki kesamaan.',
                'category' => 'Kognitif',
                'level' => 'Menengah',
                'status' => 'Aktif',
                'icon' => '🧩',
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach ($games as $game)
        <div class="bg-white rounded-card shadow-sm border border-gray-100 p-5 flex flex-col">

            <div class="flex items-start justify-between gap-3">
                <div class="w-14 h-14 bg-admin-light rounded-2xl flex items-center justify-center text-3xl">
                    {{ $game['icon'] }}
                </div>

                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                    {{ $game['status'] }}
                </span>
            </div>

            <div class="mt-4 flex-1">
                <h3 class="text-lg font-bold text-text">
                    {{ $game['name'] }}
                </h3>

                <p class="text-sm text-muted mt-2 leading-relaxed">
                    {{ $game['description'] }}
                </p>

                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-xs">
                        {{ $game['category'] }}
                    </span>

                    <span class="bg-blue-50 text-admin px-3 py-1 rounded-lg text-xs">
                        {{ $game['level'] }}
                    </span>
                </div>
            </div>

            <div class="flex gap-2 mt-5 pt-4 border-t border-gray-100">
                <button type="button"
                    class="flex-1 border border-admin text-admin hover:bg-admin-light rounded-xl py-2.5 text-sm font-semibold">
                    Detail
                </button>

                <button type="button"
                    class="flex-1 bg-admin hover:bg-blue-700 text-white rounded-xl py-2.5 text-sm font-semibold">
                    Edit
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <p class="text-xs text-muted">
        Catatan: Data permainan di atas merupakan data contoh untuk tampilan frontend.
    </p>

</div>
@endsection
