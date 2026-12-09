
@extends('layouts.admin')

@section('title', 'Manajemen Materi')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-text">Manajemen Materi</h1>
            <p class="text-muted mt-1">
                Kelola materi pendukung pembelajaran siswa.
            </p>
        </div>

        <button type="button"
            class="bg-admin hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold">
            + Tambah Materi
        </button>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-card p-5 shadow-sm">
            <p class="text-sm text-muted">Total Materi</p>
            <h2 class="text-3xl font-bold text-text mt-2">15</h2>
        </div>

        <div class="bg-white rounded-card p-5 shadow-sm">
            <p class="text-sm text-muted">Materi Aktif</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">12</h2>
        </div>

        <div class="bg-white rounded-card p-5 shadow-sm">
            <p class="text-sm text-muted">Materi Nonaktif</p>
            <h2 class="text-3xl font-bold text-orange-500 mt-2">3</h2>
        </div>
    </div>

    {{-- Filter dan Pencarian --}}
    <div class="bg-white rounded-card shadow-sm p-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-text">Daftar Materi</h2>
                <p class="text-sm text-muted mt-1">
                    Materi pembelajaran yang tersedia di TemanBelajar.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text"
                    placeholder="Cari materi..."
                    class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-admin focus:outline-none">

                <select class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                    <option value="">Semua Kategori</option>
                    <option>Pengenalan Benda</option>
                    <option>Pengenalan Warna</option>
                    <option>Aktivitas Harian</option>
                    <option>Kemandirian</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Data Materi --}}
    @php
        $materials = [
            [
                'title' => 'Mengenal Benda di Rumah',
                'description' => 'Pengenalan benda yang sering ditemukan di lingkungan rumah.',
                'category' => 'Pengenalan Benda',
                'type' => 'Gambar',
                'status' => 'Aktif',
                'icon' => '🏠',
            ],
            [
                'title' => 'Mengenal Warna Dasar',
                'description' => 'Belajar mengenali warna merah, kuning, biru, dan hijau.',
                'category' => 'Pengenalan Warna',
                'type' => 'Gambar',
                'status' => 'Aktif',
                'icon' => '🎨',
            ],
            [
                'title' => 'Rutinitas Menggosok Gigi',
                'description' => 'Mengenal langkah sederhana menjaga kebersihan gigi.',
                'category' => 'Aktivitas Harian',
                'type' => 'Ilustrasi',
                'status' => 'Aktif',
                'icon' => '🪥',
            ],
            [
                'title' => 'Belajar Duduk dengan Tenang',
                'description' => 'Materi visual untuk mengenalkan kebiasaan duduk.',
                'category' => 'Kemandirian',
                'type' => 'Ilustrasi',
                'status' => 'Nonaktif',
                'icon' => '🪑',
            ],
            [
                'title' => 'Mengenal Hewan',
                'description' => 'Pengenalan berbagai hewan melalui gambar sederhana.',
                'category' => 'Pengenalan Benda',
                'type' => 'Gambar',
                'status' => 'Aktif',
                'icon' => '🐱',
            ],
        ];
    @endphp

    <div class="bg-white rounded-card shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-muted">
                    <tr>
                        <th class="px-5 py-4">Materi</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Jenis</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($materials as $material)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-4 min-w-64">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-admin-light flex items-center justify-center text-2xl">
                                    {{ $material['icon'] }}
                                </div>

                                <div>
                                    <p class="font-semibold text-text">
                                        {{ $material['title'] }}
                                    </p>
                                    <p class="text-xs text-muted mt-1">
                                        {{ $material['description'] }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="px-5 py-4 text-muted whitespace-nowrap">
                            {{ $material['category'] }}
                        </td>

                        <td class="px-5 py-4 text-muted">
                            {{ $material['type'] }}
                        </td>

                        <td class="px-5 py-4">
                            @if ($material['status'] === 'Aktif')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Aktif
                                </span>
                            @else
                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            <button type="button"
                                class="text-admin font-semibold hover:underline mr-3">
                                Detail
                            </button>

                            <button type="button"
                                class="text-gray-600 font-semibold hover:underline">
                                Edit
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-100">
            <p class="text-xs text-muted">
                Menampilkan 5 dari 15 materi (data contoh).
            </p>
        </div>
    </div>

    <p class="text-xs text-muted">
        Catatan: Data materi masih berupa mockup. Fitur tambah, edit, hapus,
        pencarian, dan filter belum terhubung ke backend.
    </p>

</div>
@endsection
