
@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
@php
    // DATA DUMMY UNTUK PREVIEW FRONTEND
    $admin = [
        'name' => 'Administrator',
        'email' => 'admin@temanbelajar.test',
        'role' => 'Super Administrator',
        'initial' => 'A',
        'joined' => '01 Desember 2026',
        'status' => 'Aktif',
    ];
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Profil Admin</h1>
        <p class="mt-1 text-sm text-gray-500">
            Informasi akun dan pengaturan administrator TemanBelajar.
        </p>
    </div>

    {{-- MODE PREVIEW --}}
    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
        <p class="text-sm text-amber-800">
            <strong>Mode Preview:</strong>
            Informasi akun berikut merupakan data contoh dan belum terhubung dengan database.
        </p>
    </div>

    {{-- PROFILE CARD --}}
    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-500"></div>

        <div class="px-6 pb-6">
            <div class="-mt-12 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex items-end gap-4">
                    <div class="flex h-24 w-24 items-center justify-center rounded-2xl border-4 border-white bg-blue-100 text-4xl font-bold text-blue-700 shadow-sm">
                        {{ $admin['initial'] }}
                    </div>

                    <div class="pb-1">
                        <h2 class="text-xl font-bold text-gray-800">
                            {{ $admin['name'] }}
                        </h2>
                        <p class="text-sm text-gray-500">
                            {{ $admin['role'] }}
                        </p>
                    </div>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    {{ $admin['status'] }}
                </span>
            </div>

            <div class="mt-7 grid grid-cols-1 gap-4 border-t border-gray-100 pt-6 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium text-gray-400">Email Administrator</p>
                    <p class="mt-1 font-semibold text-gray-700">{{ $admin['email'] }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-400">Tanggal Bergabung</p>
                    <p class="mt-1 font-semibold text-gray-700">{{ $admin['joined'] }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-400">Jenis Akun</p>
                    <p class="mt-1 font-semibold text-gray-700">{{ $admin['role'] }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-400">Status Akun</p>
                    <p class="mt-1 font-semibold text-green-600">{{ $admin['status'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- INFORMASI AKUN --}}
    <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-800">Informasi Akun</h2>
            <p class="mt-1 text-sm text-gray-500">
                Informasi dasar administrator.
            </p>
        </div>

        <div class="space-y-4">
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-600">
                    Nama Lengkap
                </label>
                <input
                    type="text"
                    value="{{ $admin['name'] }}"
                    readonly
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-600">
                    Email
                </label>
                <input
                    type="email"
                    value="{{ $admin['email'] }}"
                    readonly
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-600">
                    Peran Pengguna
                </label>
                <input
                    type="text"
                    value="{{ $admin['role'] }}"
                    readonly
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none"
                >
            </div>
        </div>

        <p class="mt-4 text-xs text-gray-400">
            Pengubahan informasi akun akan tersedia setelah integrasi backend.
        </p>
    </section>

    {{-- KEAMANAN --}}
    <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-800">Keamanan Akun</h2>
            <p class="mt-1 text-sm text-gray-500">
                Informasi mengenai perlindungan akun administrator.
            </p>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xl">
                    🔒
                </div>

                <div>
                    <h3 class="font-semibold text-gray-800">Kata Sandi</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Pengaturan perubahan kata sandi akun.
                    </p>
                </div>
            </div>

            <span class="w-fit rounded-lg bg-gray-100 px-4 py-2 text-xs font-medium text-gray-500">
                Belum tersedia
            </span>
        </div>

        <div class="my-5 border-t border-gray-100"></div>

        <div class="flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-50 text-xl">
                🛡️
            </div>

            <div>
                <h3 class="font-semibold text-gray-800">Perlindungan Akun</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Akses akun dan pengelolaan hak administrator akan mengikuti
                    sistem autentikasi dan role pengguna.
                </p>
            </div>
        </div>
    </section>

</div>
@endsection
