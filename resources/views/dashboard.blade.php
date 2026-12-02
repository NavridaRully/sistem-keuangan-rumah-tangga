<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Keuangan Rumah Tangga</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-800 flex flex-col">

    <!-- Komponen Navbar Terpisah -->
    @include('components.navbar')

    <!-- Konten Utama -->
    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8 flex-1">

        <!-- Header & Tombol Aksi Utama -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Ringkasan Keuangan</h1>
                <p class="text-sm text-slate-500">Pantau arus kas masuk, pengeluaran, dan pos anggaran rumah tangga.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('transactions.create', ['jenis' => 'masuk']) }}"
                    class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    + Catat Pemasukan
                </a>
                <a href="{{ route('transactions.create', ['jenis' => 'keluar']) }}"
                    class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-semibold rounded-lg shadow-sm transition">
                    - Catat Pengeluaran
                </a>
            </div>
        </div>

        <!-- 3 Kartu Statistik Utama -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Saldo Bersih</p>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">Kas Aktif</span>
                </div>
                <p class="text-2xl font-bold text-slate-800 mt-3">
                    Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-400 mt-2">Selisih pemasukan dan pengeluaran</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Pemasukan</p>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Masuk</span>
                </div>
                <p class="text-2xl font-bold text-emerald-600 mt-3">
                    + Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-400 mt-2">Akumulasi seluruh dana masuk</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Pengeluaran</p>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-rose-50 text-rose-700">Keluar</span>
                </div>
                <p class="text-2xl font-bold text-rose-600 mt-3">
                    - Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-400 mt-2">Akumulasi seluruh belanja & tagihan</p>
            </div>
        </div>

        <!-- Pintasan Komponen Modul (Status Pengembangan) -->
        <div>
            <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3">Modul & Komponen Sistem</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="#" onclick="alertDalamProses(event, 'Manajemen Kategori')"
                    class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-400 transition flex items-start justify-between group">
                    <div>
                        <p class="font-semibold text-slate-800 group-hover:text-emerald-600 transition">Kategori Transaksi</p>
                        <p class="text-xs text-slate-500 mt-1">Atur pos pemasukan & belanja</p>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-amber-100 text-amber-700">Proses</span>
                </a>

                <a href="#" onclick="alertDalamProses(event, 'Anggaran Bulanan (Budgeting)')"
                    class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-400 transition flex items-start justify-between group">
                    <div>
                        <p class="font-semibold text-slate-800 group-hover:text-emerald-600 transition">Anggaran Bulanan</p>
                        <p class="text-xs text-slate-500 mt-1">Batas pengeluaran per bulan</p>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-amber-100 text-amber-700">Proses</span>
                </a>

                <a href="#" onclick="alertDalamProses(event, 'Tabungan & Target Dana')"
                    class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-400 transition flex items-start justify-between group">
                    <div>
                        <p class="font-semibold text-slate-800 group-hover:text-emerald-600 transition">Target Tabungan</p>
                        <p class="text-xs text-slate-500 mt-1">Dana darurat & rencana keluarga</p>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-amber-100 text-amber-700">Proses</span>
                </a>

                <a href="#" onclick="alertDalamProses(event, 'Rekap Laporan & Export')"
                    class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-400 transition flex items-start justify-between group">
                    <div>
                        <p class="font-semibold text-slate-800 group-hover:text-emerald-600 transition">Laporan Keuangan</p>
                        <p class="text-xs text-slate-500 mt-1">Unduh rekap bulanan (Excel/PDF)</p>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-amber-100 text-amber-700">Proses</span>
                </a>
            </div>
        </div>

        <!-- Tabel Transaksi Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-slate-800">Transaksi Terbaru</h2>
                    <p class="text-xs text-slate-500">10 catatan transaksi terakhir Anda</p>
                </div>

                <a href="{{ Route::has('transactions.index') ? route('transactions.index') : '#' }}"
                    @if (!Route::has('transactions.index')) onclick="alertDalamProses(event, 'Daftar Semua Transaksi')" @endif
                    class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                    Lihat Semua Transaksi →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                            <th class="py-3.5 px-6 font-semibold">Tanggal</th>
                            <th class="py-3.5 px-6 font-semibold">Keterangan</th>
                            <th class="py-3.5 px-6 font-semibold">Kategori</th>
                            <th class="py-3.5 px-6 font-semibold text-right">Nominal</th>
                            <th class="py-3.5 px-6 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($transaksiTerbaru as $item)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-6 text-slate-600 whitespace-nowrap">{{ $item['tanggal'] }}</td>
                                <td class="py-3.5 px-6 font-medium text-slate-800">{{ $item['keterangan'] }}</td>
                                <td class="py-3.5 px-6">
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-700">
                                        {{ $item['kategori'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-right font-semibold whitespace-nowrap {{ $item['jenis'] === 'masuk' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $item['jenis'] === 'masuk' ? '+' : '-' }} Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-6 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('transactions.edit', $item['id']) }}"
                                            class="px-2.5 py-1 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-md transition">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('transactions.destroy', $item['id']) }}" class="form-hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-2.5 py-1 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-md transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 px-6 text-center text-slate-500">
                                    Belum ada catatan transaksi. Silakan klik <strong>+ Catat Pemasukan</strong> atau <strong>- Catat Pengeluaran</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Komponen Alert Terpisah -->
    @include('components.alert')
</body>
</html>