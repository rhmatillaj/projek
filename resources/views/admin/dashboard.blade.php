
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
        Selamat Datang, Admin! 👋
    </h1>
    <p class="text-muted mt-2">
        Berikut ringkasan pengelolaan sistem TemanBelajar.
    </p>
</div>

{{-- Statistik Sistem --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    <div class="bg-white p-6 rounded-card shadow-sm">
        <p class="text-sm text-muted">Total Guru</p>
        <h2 class="text-3xl font-extrabold text-admin mt-2">12</h2>
        <p class="text-xs text-muted mt-2">Data contoh</p>
    </div>

    <div class="bg-white p-6 rounded-card shadow-sm">
        <p class="text-sm text-muted">Total Siswa</p>
        <h2 class="text-3xl font-extrabold text-brand mt-2">48</h2>
        <p class="text-xs text-muted mt-2">Data contoh</p>
    </div>

    <div class="bg-white p-6 rounded-card shadow-sm">
        <p class="text-sm text-muted">Permainan Edukasi</p>
        <h2 class="text-3xl font-extrabold text-orange-500 mt-2">8</h2>
        <p class="text-xs text-muted mt-2">Data contoh</p>
    </div>

    <div class="bg-white p-6 rounded-card shadow-sm">
        <p class="text-sm text-muted">Materi Belajar</p>
        <h2 class="text-3xl font-extrabold text-purple-600 mt-2">15</h2>
        <p class="text-xs text-muted mt-2">Data contoh</p>
    </div>

</div>

{{-- Aktivitas Sistem --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

    <div class="xl:col-span-2 bg-white rounded-card p-6 shadow-sm">
        <h3 class="font-bold text-gray-800 text-lg mb-5">
            Aktivitas Sistem
        </h3>

        <div class="space-y-5">

            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-admin-light flex items-center justify-center">
                    👨‍🏫
                </div>
                <div>
                    <p class="font-semibold text-sm">Guru baru ditambahkan</p>
                    <p class="text-xs text-muted mt-1">Contoh aktivitas sistem</p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-brand-light flex items-center justify-center">
                    🎮
                </div>
                <div>
                    <p class="font-semibold text-sm">Permainan baru dibuat</p>
                    <p class="text-xs text-muted mt-1">Contoh aktivitas sistem</p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center">
                    📚
                </div>
                <div>
                    <p class="font-semibold text-sm">Materi pembelajaran diperbarui</p>
                    <p class="text-xs text-muted mt-1">Contoh aktivitas sistem</p>
                </div>
            </div>

        </div>
    </div>

    <div class="bg-admin rounded-card p-6 text-white shadow-sm">
        <p class="text-sm text-blue-100">Informasi Sistem</p>
        <h3 class="text-xl font-bold mt-2">TemanBelajar</h3>

        <p class="text-sm text-blue-100 mt-4 leading-relaxed">
            Platform permainan edukasi untuk mendukung proses belajar
            anak berkebutuhan khusus.
        </p>

        <div class="mt-6 pt-5 border-t border-white/20">
            <p class="text-sm font-semibold">Panel Administrator</p>
            <p class="text-xs text-blue-100 mt-1">
                Pengelolaan sistem terpusat
            </p>
        </div>
    </div>

</div>

@endsection
