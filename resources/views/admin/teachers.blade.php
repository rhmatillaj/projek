
@extends('layouts.admin')

@section('title', 'Data Guru')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Data Guru</h1>
        <p class="text-muted mt-1">Kelola akun dan informasi guru TemanBelajar.</p>
    </div>

    <button class="bg-admin hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold">
        + Tambah Guru
    </button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">

    <div class="bg-white p-5 rounded-card shadow-sm">
        <p class="text-sm text-muted">Total Guru</p>
        <h2 class="text-3xl font-bold text-admin mt-2">12</h2>
    </div>

    <div class="bg-white p-5 rounded-card shadow-sm">
        <p class="text-sm text-muted">Akun Aktif</p>
        <h2 class="text-3xl font-bold text-green-600 mt-2">10</h2>
    </div>

    <div class="bg-white p-5 rounded-card shadow-sm">
        <p class="text-sm text-muted">Akun Nonaktif</p>
        <h2 class="text-3xl font-bold text-orange-500 mt-2">2</h2>
    </div>

</div>

<div class="bg-white rounded-card shadow-sm p-5">

    <div class="flex flex-col md:flex-row gap-3 justify-between mb-6">
        <input
            type="text"
            placeholder="Cari nama atau email guru..."
            class="w-full md:max-w-sm border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-admin"
        >

        <select class="border border-gray-200 rounded-xl px-4 py-3">
            <option>Semua Status</option>
            <option>Aktif</option>
            <option>Nonaktif</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left min-w-[650px]">
            <thead>
                <tr class="border-b border-gray-100 text-sm text-muted">
                    <th class="py-4 px-3">Nama Guru</th>
                    <th class="py-4 px-3">Email</th>
                    <th class="py-4 px-3">Jumlah Siswa</th>
                    <th class="py-4 px-3">Status</th>
                    <th class="py-4 px-3">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-sm">

                <tr class="border-b border-gray-50">
                    <td class="py-4 px-3 font-semibold">Siti Rahmawati</td>
                    <td class="py-4 px-3 text-muted">siti@example.com</td>
                    <td class="py-4 px-3">8 siswa</td>
                    <td class="py-4 px-3">
                        <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Aktif
                        </span>
                    </td>
                    <td class="py-4 px-3">
                        <button class="text-admin font-semibold">Detail</button>
                    </td>
                </tr>

                <tr class="border-b border-gray-50">
                    <td class="py-4 px-3 font-semibold">Budi Santoso</td>
                    <td class="py-4 px-3 text-muted">budi@example.com</td>
                    <td class="py-4 px-3">5 siswa</td>
                    <td class="py-4 px-3">
                        <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Aktif
                        </span>
                    </td>
                    <td class="py-4 px-3">
                        <button class="text-admin font-semibold">Detail</button>
                    </td>
                </tr>

                <tr>
                    <td class="py-4 px-3 font-semibold">Dewi Anggraini</td>
                    <td class="py-4 px-3 text-muted">dewi@example.com</td>
                    <td class="py-4 px-3">0 siswa</td>
                    <td class="py-4 px-3">
                        <span class="bg-orange-50 text-orange-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Nonaktif
                        </span>
                    </td>
                    <td class="py-4 px-3">
                        <button class="text-admin font-semibold">Detail</button>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    <p class="text-xs text-muted mt-5">
        Data di atas merupakan contoh tampilan, belum terhubung ke database.
    </p>

</div>

@endsection
