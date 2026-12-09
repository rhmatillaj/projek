
<aside class="hidden lg:flex w-64 min-h-screen bg-white border-r border-gray-100 flex-col">

    <div class="p-6 border-b border-gray-100">
        <h1 class="text-2xl font-extrabold text-admin">
            TemanBelajar
        </h1>
        <p class="text-xs text-muted mt-1">Panel Administrator</p>
    </div>

    <nav class="flex-1 p-4 space-y-2">

        <p class="px-3 pt-2 pb-1 text-xs font-bold text-muted uppercase">
            Menu Utama
        </p>

        <a href="/admin/dashboard"
           class="flex items-center gap-3 px-4 py-3 rounded-xl bg-admin-light text-admin font-semibold">
            <span>📊</span>
            Dashboard
        </a>

        <a href="/admin/teachers"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-admin-light hover:text-admin">
            <span>👨‍🏫</span>
            Data Guru
        </a>

        <a href="/admin/students"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-admin-light hover:text-admin">
            <span>👧</span>
            Data Siswa
        </a>

        <p class="px-3 pt-5 pb-1 text-xs font-bold text-muted uppercase">
            Pengelolaan
        </p>

        <a href="/admin/games"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-admin-light hover:text-admin">
            <span>🎮</span>
            Permainan
        </a>

        <a href="/admin/materials"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-admin-light hover:text-admin">
            <span>📚</span>
            Materi Belajar
        </a>

        <a href="/admin/reports"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-admin-light hover:text-admin">
            <span>📈</span>
            Laporan
        </a>

    </nav>

    <div class="p-4 border-t border-gray-100 space-y-2">

        <a href="/admin/profile"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-admin-light hover:text-admin">
            <span>⚙️</span>
            Profil Admin
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="flex w-full items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition">
                <span>🚪</span>
                Keluar
            </button>
        </form>

    </div>

</aside>
