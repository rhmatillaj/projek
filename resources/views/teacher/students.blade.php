
@extends('layouts.dashboard')

@section('title', 'Data Siswa')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Data Siswa
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola data dan informasi siswa TemanBelajar.
            </p>
        </div>

        <button type="button"
            class="bg-brand hover:bg-green-700 text-white px-5 py-3 rounded-xl font-semibold">
            + Tambah Siswa
        </button>
    </section>

    {{-- Summary --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">

        <div class="bg-white p-5 rounded-card border border-gray-100 shadow-sm">
            <p class="text-sm text-gray-500">Total Siswa</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">24</h2>
            <p class="text-xs text-gray-400 mt-1">Seluruh siswa terdaftar</p>
        </div>

        <div class="bg-white p-5 rounded-card border border-gray-100 shadow-sm">
            <p class="text-sm text-gray-500">Siswa Aktif</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">21</h2>
            <p class="text-xs text-gray-400 mt-1">Siswa aktif belajar</p>
        </div>

        <div class="bg-white p-5 rounded-card border border-gray-100 shadow-sm">
            <p class="text-sm text-gray-500">Siswa Tidak Aktif</p>
            <h2 class="text-3xl font-bold text-orange-500 mt-2">3</h2>
            <p class="text-xs text-gray-400 mt-1">Perlu diperiksa kembali</p>
        </div>

    </section>

    {{-- Student Table --}}
    <section class="bg-white rounded-card border border-gray-100 shadow-sm">

        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">
                Daftar Siswa
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi siswa yang terdaftar di sistem.
            </p>
        </div>

        {{-- Search and Filter --}}
        <div class="p-6 flex flex-col md:flex-row gap-3">

            <input
                type="search"
                placeholder="Cari nama atau kode siswa..."
                class="w-full md:flex-1 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-200">

            <select class="border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-600">
                <option>Semua Kelas</option>
                <option>Kelas 1</option>
                <option>Kelas 2</option>
                <option>Kelas 3</option>
            </select>

            <select class="border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-600">
                <option>Semua Status</option>
                <option>Aktif</option>
                <option>Tidak Aktif</option>
            </select>

        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Kode Siswa</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 text-sm">

                    @foreach ([
                        ['Andi', 'TB001', 'Kelas 1', 'Aktif', '👦'],
                        ['Siti', 'TB002', 'Kelas 2', 'Aktif', '👧'],
                        ['Budi', 'TB003', 'Kelas 1', 'Tidak Aktif', '👦'],
                        ['Rina', 'TB004', 'Kelas 3', 'Aktif', '👧'],
                    ] as $student)

                    <tr class="hover:bg-gray-50">

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-xl">
                                    {{ $student[4] }}
                                </div>

                                <span class="font-semibold text-gray-700">
                                    {{ $student[0] }}
                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ $student[1] }}
                        </td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ $student[2] }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($student[3] === 'Aktif')
                                <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                    Aktif
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-orange-50 text-orange-700 text-xs font-semibold">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3 text-sm">
                                <button type="button" class="text-blue-600 font-semibold">
                                    Detail
                                </button>
                                <button type="button" class="text-brand font-semibold">
                                    Edit
                                </button>
                            </div>
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="p-5 border-t border-gray-100 text-sm text-gray-500">
            Menampilkan 4 dari 24 siswa
        </div>

    </section>

</div>

@endsection
