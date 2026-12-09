
@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
@php
    // DATA DUMMY UNTUK PREVIEW FRONTEND
    $summary = [
        [
            'label' => 'Total Sesi Belajar',
            'value' => '156',
            'description' => 'Seluruh sesi pembelajaran',
            'icon' => '📚',
            'color' => 'blue',
        ],
        [
            'label' => 'Siswa Berpartisipasi',
            'value' => '48',
            'description' => 'Siswa yang mengikuti sesi',
            'icon' => '👧',
            'color' => 'green',
        ],
        [
            'label' => 'Aktivitas Selesai',
            'value' => '428',
            'description' => 'Aktivitas permainan selesai',
            'icon' => '🎮',
            'color' => 'purple',
        ],
        [
            'label' => 'Penyelesaian Aktivitas',
            'value' => '87%',
            'description' => 'Rata-rata penyelesaian',
            'icon' => '⭐',
            'color' => 'orange',
        ],
    ];

    $weeklyActivity = [
        ['day' => 'Senin', 'sessions' => 18],
        ['day' => 'Selasa', 'sessions' => 25],
        ['day' => 'Rabu', 'sessions' => 21],
        ['day' => 'Kamis', 'sessions' => 30],
        ['day' => 'Jumat', 'sessions' => 24],
        ['day' => 'Sabtu', 'sessions' => 12],
        ['day' => 'Minggu', 'sessions' => 8],
    ];

    $students = [
        [
            'name' => 'Alya Putri',
            'teacher' => 'Bu Siti',
            'sessions' => 12,
            'completed' => 35,
            'progress' => 92,
        ],
        [
            'name' => 'Rizky Pratama',
            'teacher' => 'Pak Budi',
            'sessions' => 10,
            'completed' => 28,
            'progress' => 80,
        ],
        [
            'name' => 'Nadia Safitri',
            'teacher' => 'Bu Rina',
            'sessions' => 8,
            'completed' => 22,
            'progress' => 75,
        ],
        [
            'name' => 'Fajar Ramadhan',
            'teacher' => 'Bu Siti',
            'sessions' => 7,
            'completed' => 18,
            'progress' => 65,
        ],
        [
            'name' => 'Dinda Maharani',
            'teacher' => 'Pak Budi',
            'sessions' => 6,
            'completed' => 15,
            'progress' => 60,
        ],
    ];

    $activities = [
        [
            'date' => '09 Des 2026',
            'student' => 'Alya Putri',
            'teacher' => 'Bu Siti',
            'game' => 'Kenali Benda',
            'status' => 'Selesai',
        ],
        [
            'date' => '09 Des 2026',
            'student' => 'Rizky Pratama',
            'teacher' => 'Pak Budi',
            'game' => 'Mengenal Warna',
            'status' => 'Selesai',
        ],
        [
            'date' => '08 Des 2026',
            'student' => 'Nadia Safitri',
            'teacher' => 'Bu Rina',
            'game' => 'Mengenal Hewan',
            'status' => 'Selesai',
        ],
        [
            'date' => '08 Des 2026',
            'student' => 'Fajar Ramadhan',
            'teacher' => 'Bu Siti',
            'game' => 'Mengenal Angka',
            'status' => 'Berlangsung',
        ],
        [
            'date' => '07 Des 2026',
            'student' => 'Dinda Maharani',
            'teacher' => 'Pak Budi',
            'game' => 'Kenali Benda',
            'status' => 'Selesai',
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Laporan Pembelajaran
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Pantau aktivitas dan perkembangan belajar seluruh siswa TemanBelajar.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 self-start rounded-xl border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-medium text-blue-700">
            <span>📊</span>
            Rekap Seluruh Sistem
        </div>
    </div>

    {{-- INFORMASI DUMMY --}}
    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
        <p class="text-sm text-amber-800">
            <strong>Mode Preview:</strong>
            Data pada halaman ini merupakan data contoh untuk pengembangan frontend,
            belum terhubung dengan database.
        </p>
    </div>

    {{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-gray-800">
                Ringkasan Aktivitas
            </h2>
            <p class="text-sm text-gray-500">
                Gambaran umum kegiatan pembelajaran.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($summary as $item)
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-{{ $item['color'] }}-50 text-2xl">
                            {{ $item['icon'] }}
                        </div>
                    </div>

                    <p class="mt-4 text-sm font-medium text-gray-500">
                        {{ $item['label'] }}
                    </p>

                    <h3 class="mt-1 text-3xl font-bold text-gray-800">
                        {{ $item['value'] }}
                    </h3>

                    <p class="mt-2 text-xs text-gray-400">
                        {{ $item['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- GRAFIK AKTIVITAS --}}
    <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-800">
                Aktivitas Pembelajaran Mingguan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Jumlah sesi pembelajaran berdasarkan hari.
            </p>
        </div>

        <div class="space-y-5">
            @foreach ($weeklyActivity as $item)
                <div class="grid grid-cols-12 items-center gap-3">
                    <div class="col-span-3 text-sm font-medium text-gray-600 sm:col-span-2">
                        {{ $item['day'] }}
                    </div>

                    <div class="col-span-7 sm:col-span-9">
                        <div class="h-3 overflow-hidden rounded-full bg-gray-100">
                            <div
                                class="h-full rounded-full bg-blue-500"
                                style="width: {{ ($item['sessions'] / 30) * 100 }}%"
                            ></div>
                        </div>
                    </div>

                    <div class="col-span-2 text-right text-sm font-semibold text-gray-700">
                        {{ $item['sessions'] }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5 flex items-center gap-2 text-xs text-gray-400">
            <span class="h-3 w-3 rounded-full bg-blue-500"></span>
            Jumlah sesi pembelajaran
        </div>
    </section>

    {{-- PERKEMBANGAN SISWA --}}
    <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-800">
                Rekap Perkembangan Siswa
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Ringkasan aktivitas belajar siswa dari seluruh guru.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left">
                <thead>
                    <tr class="border-b border-gray-100 text-xs uppercase tracking-wide text-gray-400">
                        <th class="px-3 py-3 font-semibold">Nama Siswa</th>
                        <th class="px-3 py-3 font-semibold">Guru Pendamping</th>
                        <th class="px-3 py-3 text-center font-semibold">Sesi</th>
                        <th class="px-3 py-3 text-center font-semibold">Aktivitas</th>
                        <th class="px-3 py-3 font-semibold">Indikator Aktivitas</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($students as $student)
                        <tr class="text-sm">
                            <td class="px-3 py-4 font-semibold text-gray-800">
                                {{ $student['name'] }}
                            </td>

                            <td class="px-3 py-4 text-gray-500">
                                {{ $student['teacher'] }}
                            </td>

                            <td class="px-3 py-4 text-center font-medium text-gray-700">
                                {{ $student['sessions'] }}
                            </td>

                            <td class="px-3 py-4 text-center text-gray-700">
                                {{ $student['completed'] }}
                            </td>

                            <td class="px-3 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-100">
                                        <div
                                            class="h-full rounded-full bg-green-500"
                                            style="width: {{ $student['progress'] }}%"
                                        ></div>
                                    </div>

                                    <span class="w-10 text-right text-xs font-semibold text-gray-600">
                                        {{ $student['progress'] }}%
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="mt-4 text-xs text-gray-400">
            Persentase di atas merupakan ilustrasi aktivitas, bukan penilaian klinis atau diagnosis perkembangan anak.
        </p>
    </section>

    {{-- RIWAYAT AKTIVITAS --}}
    <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-800">
                Riwayat Aktivitas Pembelajaran
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Contoh catatan sesi pembelajaran terbaru.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left">
                <thead>
                    <tr class="border-b border-gray-100 text-xs uppercase tracking-wide text-gray-400">
                        <th class="px-3 py-3 font-semibold">Tanggal</th>
                        <th class="px-3 py-3 font-semibold">Siswa</th>
                        <th class="px-3 py-3 font-semibold">Guru</th>
                        <th class="px-3 py-3 font-semibold">Permainan</th>
                        <th class="px-3 py-3 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($activities as $activity)
                        <tr class="text-sm">
                            <td class="px-3 py-4 text-gray-500">
                                {{ $activity['date'] }}
                            </td>

                            <td class="px-3 py-4 font-semibold text-gray-800">
                                {{ $activity['student'] }}
                            </td>

                            <td class="px-3 py-4 text-gray-500">
                                {{ $activity['teacher'] }}
                            </td>

                            <td class="px-3 py-4 text-gray-700">
                                {{ $activity['game'] }}
                            </td>

                            <td class="px-3 py-4">
                                @if ($activity['status'] === 'Selesai')
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        Selesai
                                    </span>
                                @else
                                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Berlangsung
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
