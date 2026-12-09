
@extends('layouts.dashboard')

@section('title', 'Profil Guru')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <section>
        <h1 class="text-2xl font-bold text-gray-800">Profil Guru</h1>
        <p class="text-sm text-gray-500 mt-1">
            Informasi akun dan identitas pengajar.
        </p>
    </section>

    {{-- Profile Overview --}}
    <section class="bg-white rounded-card border border-gray-100 p-6">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">

            <div class="w-24 h-24 rounded-full bg-brand-light flex items-center justify-center text-4xl font-bold text-brand">
                G
            </div>

            <div class="text-center sm:text-left flex-1">
                <h2 class="text-xl font-bold text-gray-800">Guru TemanBelajar</h2>
                <p class="text-sm text-gray-500 mt-1">Pengajar</p>

                <span class="inline-block mt-3 px-3 py-1 rounded-full bg-green-50 text-green-600 text-xs font-semibold">
                    Akun Aktif
                </span>
            </div>

            <button type="button"
                class="border border-brand text-brand hover:bg-brand-light px-4 py-2 rounded-xl text-sm font-semibold">
                Edit Profil
            </button>

        </div>
    </section>

    {{-- Profile Information --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white rounded-card border border-gray-100 p-6">

            <h2 class="text-lg font-bold text-gray-800 mb-5">
                Informasi Pribadi
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label class="text-sm font-semibold text-gray-600">
                        Nama Lengkap
                    </label>
                    <div class="mt-2 px-4 py-3 rounded-xl bg-gray-50 text-sm text-gray-700">
                        Guru TemanBelajar
                    </div>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-600">
                        Email
                    </label>
                    <div class="mt-2 px-4 py-3 rounded-xl bg-gray-50 text-sm text-gray-700">
                        guru@example.com
                    </div>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-600">
                        Jabatan
                    </label>
                    <div class="mt-2 px-4 py-3 rounded-xl bg-gray-50 text-sm text-gray-700">
                        Guru / Pengajar
                    </div>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-600">
                        Status Akun
                    </label>
                    <div class="mt-2 px-4 py-3 rounded-xl bg-gray-50 text-sm text-gray-700">
                        Aktif
                    </div>
                </div>

            </div>

            <p class="text-xs text-gray-400 mt-5">
                Informasi di atas masih berupa contoh dan akan dihubungkan
                dengan akun pengguna setelah integrasi backend.
            </p>

        </div>

        {{-- Account Security --}}
        <div class="bg-white rounded-card border border-gray-100 p-6">

            <h2 class="text-lg font-bold text-gray-800 mb-5">
                Keamanan Akun
            </h2>

            <div class="space-y-4">

                <div class="p-4 rounded-xl bg-gray-50">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🔒</span>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                Kata Sandi
                            </p>
                            <p class="text-xs text-gray-500">
                                Lindungi akun Anda.
                            </p>
                        </div>
                    </div>

                    <button type="button"
                        class="mt-4 w-full border border-gray-200 rounded-xl py-2 text-sm font-semibold text-gray-600">
                        Ubah Kata Sandi
                    </button>
                </div>

                <div class="p-4 rounded-xl bg-brand-light">
                    <p class="text-sm font-bold text-brand">
                        Tips Keamanan 💚
                    </p>
                    <p class="text-xs text-gray-600 mt-2">
                        Gunakan kata sandi yang kuat dan jangan membagikannya
                        kepada orang lain.
                    </p>
                </div>

            </div>

        </div>

    </section>

</div>

@endsection
