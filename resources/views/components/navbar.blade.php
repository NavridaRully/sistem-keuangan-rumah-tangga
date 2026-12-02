<nav class="bg-white border-b border-slate-200 sticky top-0 z-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <!-- Logo & Menu Navigasi -->
        <div class="flex items-center gap-8">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold shadow-sm">
                    Rp
                </div>
                <span class="font-bold text-lg text-slate-800 tracking-tight">Keuangan RT</span>
            </a>

            <!-- Menu Utama Desktop -->
            <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'text-emerald-600 font-semibold border-b-2 border-emerald-600 py-5' : 'text-slate-500 hover:text-slate-800 transition' }}">
                    Dashboard
                </a>

                <a href="{{ Route::has('transactions.index') ? route('transactions.index') : '#' }}"
                    @if (!Route::has('transactions.index')) onclick="alertDalamProses(event, 'Daftar Semua Transaksi')" @endif
                    class="{{ request()->routeIs('transactions.*') ? 'text-emerald-600 font-semibold border-b-2 border-emerald-600 py-5' : 'text-slate-500 hover:text-slate-800 transition' }}">
                    Transaksi
                </a>

                <a href="#" onclick="alertDalamProses(event, 'Manajemen Kategori')"
                    class="text-slate-500 hover:text-slate-800 transition">
                    Kategori
                </a>

                <a href="#" onclick="alertDalamProses(event, 'Anggaran Bulanan (Budgeting)')"
                    class="text-slate-500 hover:text-slate-800 transition">
                    Anggaran
                </a>

                <a href="#" onclick="alertDalamProses(event, 'Laporan & Export Keuangan')"
                    class="text-slate-500 hover:text-slate-800 transition">
                    Laporan
                </a>
            </div>
        </div>

        <!-- Profil & Tombol Keluar -->
        <div class="flex items-center gap-4">
            <div class="hidden sm:flex flex-col text-right">
                <span class="text-xs text-slate-400">Akun Aktif</span>
                <span class="text-sm font-semibold text-slate-700">{{ Auth::user()->name }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="form-logout">
                @csrf
                <button type="submit"
                    class="px-3.5 py-1.5 text-sm font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </div>

    <!-- Menu Navigasi Mobile -->
    <div class="md:hidden border-t border-slate-100 px-4 py-2.5 flex items-center gap-4 overflow-x-auto text-xs font-medium bg-slate-50">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-emerald-600 font-bold' : 'text-slate-600' }}">Dashboard</a>
        <a href="{{ Route::has('transactions.index') ? route('transactions.index') : '#' }}"
            @if (!Route::has('transactions.index')) onclick="alertDalamProses(event, 'Daftar Semua Transaksi')" @endif
            class="{{ request()->routeIs('transactions.*') ? 'text-emerald-600 font-bold' : 'text-slate-600' }}">Transaksi</a>
        <a href="#" onclick="alertDalamProses(event, 'Manajemen Kategori')" class="text-slate-600">Kategori</a>
        <a href="#" onclick="alertDalamProses(event, 'Anggaran Bulanan')" class="text-slate-600">Anggaran</a>
        <a href="#" onclick="alertDalamProses(event, 'Laporan Keuangan')" class="text-slate-600">Laporan</a>
    </div>
</nav>