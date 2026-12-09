
@php
    $menus = [
        ['label' => 'Dashboard', 'icon' => '🏠', 'url' => '/teacher/dashboard'],
        ['label' => 'Data Siswa', 'icon' => '👨‍🎓', 'url' => '/teacher/students'],
        ['label' => 'Materi Belajar', 'icon' => '📚', 'url' => '/teacher/materials'],
        ['label' => 'Permainan', 'icon' => '🎮', 'url' => '/teacher/games'],
        ['label' => 'Sesi Belajar', 'icon' => '📝', 'url' => '/teacher/sessions'],
    ];

    $currentPath = request()->path();
@endphp

<aside class="hidden lg:flex w-64 shrink-0 min-h-screen bg-white border-r border-gray-100 flex-col">

    <div class="px-6 py-7 border-b border-gray-100">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-brand-light flex items-center justify-center text-2xl">
                🌱
            </div>

            <div>
                <h1 class="text-xl font-extrabold text-brand">TemanBelajar</h1>
                <p class="text-xs text-muted">Ruang belajar menyenangkan</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 px-4 py-6">
        <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">
            Menu Utama
        </p>

        <div class="space-y-2">
            @foreach ($menus as $menu)
                <a href="{{ $menu['url'] }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl
                   {{ $currentPath === ltrim($menu['url'], '/') ? 'bg-brand-light text-brand font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-brand' }}">
                    <span class="text-xl">{{ $menu['icon'] }}</span>
                    <span class="text-sm font-medium">{{ $menu['label'] }}</span>
                </a>
            @endforeach
        </div>

        <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider mt-9 mb-4">
            Pengaturan
        </p>

        <a href="/teacher/profile"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
           {{ $currentPath === 'teacher/profile' ? 'bg-brand-light text-brand font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-brand' }}">
            <span class="text-xl">👤</span>
            <span class="text-sm font-medium">Profil Saya</span>
        </a>
    </nav>

    <div class="p-4 border-t border-gray-100 space-y-3">

        <div class="bg-brand-light rounded-2xl p-4">
            <p class="text-sm font-bold text-brand">Semangat Mengajar! 💚</p>
            <p class="text-xs text-gray-600 mt-1">
                Setiap langkah kecil adalah kemajuan.
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="flex w-full items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition"
            >
                <span class="text-xl">🚪</span>
                <span class="text-sm font-medium">Keluar</span>
            </button>
        </form>

    </div>

</aside>
