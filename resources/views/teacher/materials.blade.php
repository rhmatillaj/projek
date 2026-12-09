
@extends('layouts.dashboard')

@section('title', 'Materi Belajar')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Materi Belajar
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola materi pembelajaran untuk siswa.
            </p>
        </div>

        <button type="button"
            class="bg-brand hover:bg-green-700 text-white px-5 py-3 rounded-xl font-semibold">
            + Tambah Materi
        </button>
    </section>

    {{-- Summary --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">

        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Total Materi</p>
            <h2 class="text-3xl font-bold mt-2 text-gray-800">12</h2>
        </div>

        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Materi Aktif</p>
            <h2 class="text-3xl font-bold mt-2 text-green-600">10</h2>
        </div>

        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Kategori</p>
            <h2 class="text-3xl font-bold mt-2 text-blue-600">4</h2>
        </div>

    </section>

    {{-- Search and Filter --}}
    <section class="bg-white rounded-card border border-gray-100 p-5">
        <div class="flex flex-col md:flex-row gap-3">

            <input
                type="search"
                placeholder="Cari materi belajar..."
                class="flex-1 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-200">

            <select class="border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-600">
                <option>Semua Kategori</option>
                <option>Mengenal Warna</option>
                <option>Mengenal Bentuk</option>
                <option>Berhitung</option>
                <option>Bahasa</option>
            </select>

        </div>
    </section>

    {{-- Material Cards --}}
    <section>
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Daftar Materi
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Pilihan materi pembelajaran
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

            @php
                $materials = [
                    [
                        'title' => 'Mengenal Warna',
                        'category' => 'Mengenal Warna',
                        'description' => 'Belajar mengenali berbagai warna dasar melalui gambar.',
                        'emoji' => '🎨',
                        'level' => 'Mudah',
                        'color' => 'bg-pink-50',
                    ],
                    [
                        'title' => 'Mengenal Bentuk',
                        'category' => 'Mengenal Bentuk',
                        'description' => 'Mengenal bentuk lingkaran, persegi, dan segitiga.',
                        'emoji' => '🔺',
                        'level' => 'Mudah',
                        'color' => 'bg-blue-50',
                    ],
                    [
                        'title' => 'Belajar Berhitung',
                        'category' => 'Berhitung',
                        'description' => 'Mengenal angka dan belajar menghitung sederhana.',
                        'emoji' => '🔢',
                        'level' => 'Sedang',
                        'color' => 'bg-yellow-50',
                    ],
                    [
                        'title' => 'Mengenal Hewan',
                        'category' => 'Bahasa',
                        'description' => 'Mengenal nama dan gambar berbagai jenis hewan.',
                        'emoji' => '🐘',
                        'level' => 'Mudah',
                        'color' => 'bg-green-50',
                    ],
                    [
                        'title' => 'Mengenal Buah',
                        'category' => 'Bahasa',
                        'description' => 'Belajar mengenal nama dan bentuk buah.',
                        'emoji' => '🍎',
                        'level' => 'Mudah',
                        'color' => 'bg-orange-50',
                    ],
                    [
                        'title' => 'Mengenal Anggota Tubuh',
                        'category' => 'Bahasa',
                        'description' => 'Mengenali bagian tubuh melalui ilustrasi.',
                        'emoji' => '🧒',
                        'level' => 'Sedang',
                        'color' => 'bg-purple-50',
                    ],
                ];
            @endphp

            @foreach ($materials as $material)

            <article class="bg-white rounded-card border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition">

                <div class="{{ $material['color'] }} h-40 flex items-center justify-center">
                    <span class="text-7xl" aria-hidden="true">
                        {{ $material['emoji'] }}
                    </span>
                </div>

                <div class="p-5">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-brand bg-brand-light px-3 py-1 rounded-full">
                            {{ $material['category'] }}
                        </span>

                        <span class="text-xs text-gray-500">
                            {{ $material['level'] }}
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 mt-4">
                        {{ $material['title'] }}
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 min-h-12">
                        {{ $material['description'] }}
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
