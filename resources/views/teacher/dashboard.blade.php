@extends('layouts.dashboard')

@section('title', 'Dashboard Guru')

@section('content')

<div class="space-y-8">

    {{-- Welcome Section --}}
    <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-brand">
                {{ now()->format('l, d F Y') }}
            </p>

            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mt-2">
                Selamat datang, Guru! 👋
            </h1>

            <p class="text-gray-500 mt-2">
                Siap mendampingi siswa belajar hari ini?
            </p>
        </div>

        <button
            type="button"
            class="bg-brand hover:bg-green-700 text-white px-5 py-3 rounded-xl font-semibold shadow-sm">
            + Mulai Sesi Belajar
        </button>
    </section>

    {{-- Statistics --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-gray-800">
                Ringkasan Aktivitas
            </h2>
            <p class="text-sm text-gray-500">
                Gambaran umum kegiatan belajar siswa
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            {{-- Total Students --}}
            <div class="bg-white p-5 rounded-card shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl">
                        👨‍🎓
                    </div>
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                        Siswa
                    </span>
                </div>

                <p class="text-sm text-gray-500 mt-5">Total Siswa</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">24</h3>
                <p class="text-xs text-gray-400 mt-2">
                    Terdaftar dalam sistem
                </p>
            </div>

            {{-- Active Students --}}
            <div class="bg-white p-5 rounded-card shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl">
                        🌱
                    </div>
                    <span class="text-xs font-semibold text-green-600 bg-green-50 px-3 py-1 rounded-full">
                        Aktif
                    </span>
                </div>

                <p class="text-sm text-gray-500 mt-5">Siswa Aktif</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">21</h3>
                <p class="text-xs text-gray-400 mt-2">
                    Siswa berstatus aktif
                </p>
            </div>

            {{-- Learning Sessions --}}
            <div class="bg-white p-5 rounded-card shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center text-2xl">
                        📚
                    </div>
                    <span class="text-xs font-semibold text-orange-600 bg-orange-50 px-3 py-1 rounded-full">
                        Hari ini
                    </span>
                </div>

                <p class="text-sm text-gray-500 mt-5">Sesi Belajar</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">8</h3>
                <p class="text-xs text-gray-400 mt-2">
                    Sesi yang telah dilakukan
                </p>
            </div>

            {{-- Learning Materials --}}
            <div class="bg-white p-5 rounded-card shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-2xl">
                        🎨
                    </div>
                    <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-3 py-1 rounded-full">
                        Materi
                    </span>
                </div>

                <p class="text-sm text-gray-500 mt-5">Materi Belajar</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">12</h3>
                <p class="text-xs text-gray-400 mt-2">
                    Materi tersedia
                </p>
            </div>

        </div>
    </section>

    {{-- Main Content Grid --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Student List --}}
        <div class="xl:col-span-2 bg-white rounded-card shadow-sm border border-gray-100">

            <div class="p-6 flex items-center justify-between border-b border-gray-100">
                <div>
                    <h2 class="font-bold text-gray-800 text-lg">
                        Siswa Terbaru
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Daftar siswa yang terdaftar
                    </p>
                </div>

                <a href="#" class="text-sm font-semibold text-brand hover:underline">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Nama Siswa</th>
                            <th class="px-6 py-4 font-semibold">Kelas</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-sm">

                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                        👦
                                    </div>
                                    <span class="font-semibold text-gray-700">Andi</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500">Kelas 1</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                    Aktif
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center">
                                        👧
                                    </div>
                                    <span class="font-semibold text-gray-700">Siti</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500">Kelas 2</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                    Aktif
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                        👦
                                    </div>
                                    <span class="font-semibold text-gray-700">Budi</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500">Kelas 1</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold">
                                    Tidak Aktif
                                </span>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Activities --}}
        <div class="bg-white rounded-card shadow-sm border border-gray-100">

            <div class="p-6 border-b border-gray-100">
                <h2 class="font-bold text-gray-800 text-lg">
                    Aktivitas Terbaru
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Ringkasan kegiatan belajar
                </p>
            </div>

            <div class="p-6 space-y-6">

                <div class="flex gap-3">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-green-50 flex items-center justify-center">
                        🎮
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-700">
                            Sesi permainan selesai
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Andi menyelesaikan permainan mengenal warna
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            09.30 WIB
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-blue-50 flex items-center justify-center">
                        📖
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-700">
                            Materi dipelajari
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Siti belajar mengenal bentuk
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            10.15 WIB
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-orange-50 flex items-center justify-center">
                        ⭐
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-700">
                            Aktivitas belajar baru
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Budi memulai sesi belajar
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            11.00 WIB
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </section>

    {{-- Learning Reminder --}}
    <section class="bg-brand-light rounded-card p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">

        <div>
            <p class="text-sm font-semibold text-brand">
                TEMANBELAJAR
            </p>

            <h2 class="text-xl font-bold text-gray-800 mt-2">
                Setiap anak punya cara belajar yang unik 💚
            </h2>

            <p class="text-sm text-gray-600 mt-2">
                Ciptakan pengalaman belajar yang menyenangkan dan sesuai kebutuhan siswa.
            </p>
        </div>

        <div class="text-5xl">
            🌈
        </div>

    </section>

</div>

@endsection
