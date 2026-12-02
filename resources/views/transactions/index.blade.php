<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Transaksi - Sistem Keuangan Rumah Tangga</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-800 flex flex-col">

    <!-- Komponen Navbar Terpisah -->
    @include('components.navbar')

    <!-- Konten Utama -->
    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6 flex-1">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Daftar Semua Transaksi</h1>
                <p class="text-sm text-slate-500">Cari, filter, dan kelola seluruh riwayat pemasukan maupun pengeluaran.</p>
            </div>

            <div class="flex items-center gap-3">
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

        <!-- Bar Pencarian & Filter -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-6">
                    <label for="search" class="block text-xs font-semibold text-slate-500 uppercase mb-1.5">Cari Keterangan / Kategori</label>
                    <input type="text" id="search" name="search" value="{{ $search }}"
                        placeholder="Ketik kata kunci (misal: Gaji, Listrik, Dapur)..."
                        class="w-full px-4 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div class="md:col-span-3">
                    <label for="jenis" class="block text-xs font-semibold text-slate-500 uppercase mb-1.5">Jenis Transaksi</label>
                    <select id="jenis" name="jenis"
                        class="w-full px-4 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="">Semua Jenis</option>
                        <option value="masuk" {{ $jenis === 'masuk' ? 'selected' : '' }}>Pemasukan (+)</option>
                        <option value="keluar" {{ $jenis === 'keluar' ? 'selected' : '' }}>Pengeluaran (-)</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex items-center gap-2">
                    <button type="submit"
                        class="w-full py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition cursor-pointer">
                        Filter
                    </button>
                    @if ($search || $jenis)
                        <a href="{{ route('transactions.index') }}"
                            class="py-2 px-3.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-lg transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Transaksi -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <span class="text-sm text-slate-600">
                    Menampilkan <strong>{{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }}</strong> dari <strong>{{ $transactions->total() }}</strong> transaksi
                </span>

                @if ($jenis)
                    <span class="text-sm font-semibold {{ $jenis === 'masuk' ? 'text-emerald-600' : 'text-rose-600' }}">
                        Total {{ $jenis === 'masuk' ? 'Pemasukan' : 'Pengeluaran' }} Terfilter: Rp {{ number_format($totalFiltered, 0, ',', '.') }}
                    </span>
                @endif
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
                        @forelse ($transactions as $item)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-6 text-slate-600 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                </td>
                                <td class="py-3.5 px-6 font-medium text-slate-800">{{ $item->keterangan }}</td>
                                <td class="py-3.5 px-6">
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-700">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-right font-semibold whitespace-nowrap {{ $item->jenis === 'masuk' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $item->jenis === 'masuk' ? '+' : '-' }} Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-6 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('transactions.edit', $item->id) }}"
                                            class="px-2.5 py-1 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-md transition">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('transactions.destroy', $item->id) }}" class="form-hapus">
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
                                    Tidak ada transaksi yang cocok dengan pencarian atau filter Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Navigasi Pagination -->
            @if ($transactions->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>

    </main>

    <!-- Komponen Alert Terpisah -->
    @include('components.alert')
</body>
</html>