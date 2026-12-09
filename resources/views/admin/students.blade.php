
@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-text">Data Siswa</h1>
            <p class="text-muted mt-1">Kelola seluruh data siswa TemanBelajar.</p>
        </div>

        <button type="button"
            class="bg-admin hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold">
            + Tambah Siswa
        </button>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-card p-5 shadow-sm">
            <p class="text-sm text-muted">Total Siswa</p>
            <h2 class="text-3xl font-bold text-text mt-2">48</h2>
        </div>

        <div class="bg-white rounded-card p-5 shadow-sm">
            <p class="text-sm text-muted">Siswa Aktif</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">42</h2>
        </div>

        <div class="bg-white rounded-card p-5 shadow-sm">
            <p class="text-sm text-muted">Siswa Nonaktif</p>
            <h2 class="text-3xl font-bold text-orange-500 mt-2">6</h2>
        </div>
    </div>

    {{-- Daftar Siswa --}}
    <div class="bg-white rounded-card shadow-sm p-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-bold text-text">Daftar Siswa</h2>
                <p class="text-sm text-muted mt-1">Informasi seluruh siswa yang terdaftar.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text"
                    placeholder="Cari nama siswa..."
                    class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm w-full sm:w-56 focus:ring-2 focus:ring-admin focus:outline-none">

                <select class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                    <option value="">Semua Status</option>
                    <option>Aktif</option>
                    <option>Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-muted">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg">Nama Siswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Guru Pendamping</th>
                        <th class="px-4 py-3">Progres</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 rounded-r-lg">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @php
                        $students = [
                            ['name' => 'Andi Pratama', 'class' => '1A', 'teacher' => 'Siti Rahmawati', 'progress' => 80, 'status' => 'Aktif'],
                            ['name' => 'Bunga Maharani', 'class' => '1B', 'teacher' => 'Budi Santoso', 'progress' => 65, 'status' => 'Aktif'],
                            ['name' => 'Cahaya Putri', 'class' => '2A', 'teacher' => 'Dewi Anggraini', 'progress' => 45, 'status' => 'Aktif'],
                            ['name' => 'Dimas Saputra', 'class' => '2B', 'teacher' => 'Siti Rahmawati', 'progress' => 30, 'status' => 'Nonaktif'],
                        ];
                    @endphp

                    @foreach ($students as $student)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 font-semibold text-text">{{ $student['name'] }}</td>
                        <td class="px-4 py-4 text-muted">{{ $student['class'] }}</td>
                        <td class="px-4 py-4 text-muted">{{ $student['teacher'] }}</td>
                        <td class="px-4 py-4 min-w-36">
                            <div class="flex items-center gap-2">
                                <div class="w-20 bg-gray-100 rounded-full h-2">
                                    <div class="bg-admin h-2 rounded-full"
                                        style="width: {{ $student['progress'] }}%"></div>
                                </div>
                                <span class="text-xs text-muted">{{ $student['progress'] }}%</span>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            @if ($student['status'] === 'Aktif')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Aktif</span>
                            @else
                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-semibold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <button type="button" class="text-admin font-semibold hover:underline">
                                Detail
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="text-xs text-muted mt-4">
            Menampilkan 4 dari 48 siswa (data contoh).
        </p>
    </div>
</div>
@endsection
