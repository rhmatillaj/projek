
@extends('layouts.dashboard')

@section('title', 'Sesi Belajar')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Sesi Belajar</h1>
            <p class="text-sm text-gray-500 mt-1">
                Pantau dan kelola aktivitas belajar siswa.
            </p>
        </div>

        <button type="button"
            class="bg-brand hover:bg-green-700 text-white px-5 py-3 rounded-xl font-semibold">
            + Buat Sesi
        </button>
    </section>

    {{-- Summary --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Total Sesi</p>
            <h2 class="text-3xl font-bold mt-2 text-gray-800">32</h2>
        </div>

        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Sedang Berlangsung</p>
            <h2 class="text-3xl font-bold mt-2 text-blue-600">3</h2>
        </div>

        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Selesai</p>
            <h2 class="text-3xl font-bold mt-2 text-green-600">25</h2>
        </div>

        <div class="bg-white rounded-card border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Dibatalkan</p>
            <h2 class="text-3xl font-bold mt-2 text-red-500">4</h2>
        </div>

    </section>

    {{-- Filter --}}
    <section class="bg-white rounded-card border border-gray-100 p-5">
        <div class="flex flex-col md:flex-row gap-3">

            <input type="search"
                placeholder="Cari nama siswa..."
                class="flex-1 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-200">

            <select class="border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-600">
                <option>Semua Status</option>
                <option>Berlangsung</option>
                <option>Selesai</option>
                <option>Dibatalkan</option>
            </select>

            <input type="date"
                class="border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-600">

        </div>
    </section>

    {{-- Session Table --}}
    <section class="bg-white rounded-card border border-gray-100 overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">Riwayat Sesi Belajar</h2>
            <p class="text-sm text-gray-500 mt-1">
                Daftar aktivitas pembelajaran siswa.
            </p>
        </div>

        @php
            $sessions = [
                [
                    'student' => 'Andi Saputra',
                    'code' => 'TB001',
                    'date' => '08 Des 2026',
                    'time' => '09:00',
                    'duration' => '20 menit',
                    'status' => 'Berlangsung',
                ],
                [
                    'student' => 'Siti Aminah',
                    'code' => 'TB002',
                    'date' => '08 Des 2026',
                    'time' => '08:30',
                    'duration' => '30 menit',
                    'status' => 'Selesai',
                ],
                [
                    'student' => 'Budi Santoso',
                    'code' => 'TB003',
                    'date' => '07 Des 2026',
                    'time' => '10:00',
                    'duration' => '15 menit',
                    'status' => 'Selesai',
                ],
                [
                    'student' => 'Rina Putri',
                    'code' => 'TB004',
                    'date' => '07 Des 2026',
                    'time' => '11:00',
                    'duration' => '-',
                    'status' => 'Dibatalkan',
                ],
            ];
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full text-left min-w-[750px]">

                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Durasi</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 text-sm">
                    @foreach ($sessions as $session)
                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $session['student'] }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $session['code'] }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $session['date'] }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $session['time'] }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $session['duration'] }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($session['status'] === 'Berlangsung')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">
                                        Berlangsung
                                    </span>
                                @elseif ($session['status'] === 'Selesai')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-600">
                                        Selesai
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <button type="button"
                                    class="text-brand font-semibold hover:underline">
                                    Detail
                                </button>
                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </section>

</div>

@endsection
