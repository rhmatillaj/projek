
<header class="min-h-20 bg-white border-b border-gray-100 px-5 md:px-8 flex items-center justify-between gap-4">

    <div class="flex items-center gap-3">

        {{-- Mobile Menu --}}
        <details class="relative lg:hidden">
            <summary class="list-none cursor-pointer w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-xl">
                ☰
            </summary>

            <div class="absolute left-0 top-12 z-50 w-60 bg-white border border-gray-100 rounded-2xl shadow-xl p-3">

                @php
                    $mobileMenus = [
                        ['label' => 'Dashboard', 'icon' => '🏠', 'url' => '/teacher/dashboard'],
                        ['label' => 'Data Siswa', 'icon' => '👨‍🎓', 'url' => '/teacher/students'],
                        ['label' => 'Materi Belajar', 'icon' => '📚', 'url' => '/teacher/materials'],
                        ['label' => 'Permainan', 'icon' => '🎮', 'url' => '/teacher/games'],
                        ['label' => 'Sesi Belajar', 'icon' => '📝', 'url' => '/teacher/sessions'],
                        ['label' => 'Profil Saya', 'icon' => '👤', 'url' => '/teacher/profile'],
                    ];
                @endphp

                <p class="text-xs font-bold text-gray-400 uppercase px-3 py-2">
                    Menu Utama
                </p>

                @foreach ($mobileMenus as $menu)
                    <a href="{{ $menu['url'] }}"
                       class="block px-3 py-3 rounded-xl text-sm
                       {{ request()->path() === ltrim($menu['url'], '/') ? 'bg-brand-light text-brand font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                        {{ $menu['icon'] }} {{ $menu['label'] }}
                    </a>
                @endforeach

            </div>
        </details>

        <div>
            <h2 class="text-lg font-bold text-gray-800">
                @yield('title', 'Dashboard Guru')
            </h2>

            <p class="text-xs md:text-sm text-muted">
                Selamat datang di TemanBelajar
            </p>
        </div>

    </div>

    <div class="flex items-center gap-3">
        <div class="hidden sm:block text-right">
            <p class="text-sm font-bold text-gray-800">Guru</p>
            <p class="text-xs text-muted">Pengajar</p>
        </div>

        <div class="w-10 h-10 rounded-full bg-brand-light flex items-center justify-center text-brand font-bold">
            G
        </div>
    </div>

</header>
