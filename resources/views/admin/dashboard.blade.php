
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
        Selamat Datang, {{ auth()->user()->name }}! 👋
    </h1>
    <p class="text-muted mt-2">
        Berikut ringkasan pengelolaan sistem TemanBelajar.
    </p>
</div>

{{-- Statistik Sistem --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    <div class="bg-white p-6 rounded-card shadow-sm">
        <p class="text-sm text-muted">Total Guru</p>
        <h2 class="text-3xl font-extrabold text-admin mt-2">
            {{ $statistics['total_teachers'] ?? 0 }}
        </h2>
        <p class="text-xs text-muted mt-2">Guru terdaftar dan aktif</p>
    </div>

    <div class="bg-white p-6 rounded-card shadow-sm">
        <p class="text-sm text-muted">Total Siswa</p>
        <h2 class="text-3xl font-extrabold text-brand mt-2">
            {{ $statistics['total_students'] ?? 0 }}
        </h2>
        <p class="text-xs text-muted mt-2">Seluruh siswa terdaftar</p>
    </div>

    <div class="bg-white p-6 rounded-card shadow-sm">
        <p class="text-sm text-muted">Permainan Edukasi</p>
        <h2 class="text-3xl font-extrabold text-orange-500 mt-2">
            {{ $statistics['total_games'] ?? 0 }}
        </h2>
        <p class="text-xs text-muted mt-2">Permainan tersedia</p>
    </div>

    <div class="bg-white p-6 rounded-card shadow-sm">
        <p class="text-sm text-muted">Materi Belajar</p>
        <h2 class="text-3xl font-extrabold text-purple-600 mt-2">
            {{ $statistics['total_materials'] ?? 0 }}
        </h2>
        <p class="text-xs text-muted mt-2">Materi terdaftar</p>
    </div>

</div>

{{-- Statistik Tambahan --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

    <div class="bg-white p-5 rounded-card shadow-sm">
        <p class="text-sm text-muted">Siswa Aktif</p>
        <h2 class="text-2xl font-bold text-brand mt-2">
            {{ $statistics['active_students'] ?? 0 }}
        </h2>
    </div>

    <div class="bg-white p-5 rounded-card shadow-sm">
        <p class="text-sm text-muted">Total Sesi Belajar</p>
        <h2 class="text-2xl font-bold text-admin mt-2">
            {{ $statistics['total_sessions'] ?? 0 }}
        </h2>
    </div>

    <div class="bg-white p-5 rounded-card shadow-sm">
        <p class="text-sm text-muted">Sesi Berlangsung</p>
        <h2 class="text-2xl font-bold text-orange-500 mt-2">
            {{ $statistics['ongoing_sessions'] ?? 0 }}
        </h2>
    </div>

</div>

{{-- Aktivitas Sistem --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

    <div class="xl:col-span-2 bg-white rounded-card p-6 shadow-sm">
        <h3 class="font-bold text-gray-800 text-lg mb-5">
            Siswa Terbaru
        </h3>

        <div class="space-y-4">

            @forelse ($latest_students ?? [] as $student)
                <div class="flex items-center gap-4 border-b border-gray-100 pb-4 last:border-0">

                    <div class="w-10 h-10 rounded-xl bg-brand-light flex items-center justify-center">
                        👨‍🎓
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-sm text-gray-800">
                            {{ $student->name }}
                        </p>
                        <p class="text-xs text-muted mt-1">
                            {{ $student->class_name ?? 'Kelas belum diisi' }}
                        </p>
                    </div>

                    <span class="text-xs text-muted">
                        {{ $student->created_at?->format('d/m/Y') }}
                    </span>

                </div>
            @empty
                <p class="text-sm text-muted py-4">
                    Belum ada data siswa.
                </p>
            @endforelse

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
