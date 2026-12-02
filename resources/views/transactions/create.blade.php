<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Transaksi - Sistem Keuangan Rumah Tangga</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-800 flex flex-col">

    <!-- Komponen Navbar Terpisah -->
    @include('components.navbar')

    <!-- Konten Utama -->
    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 flex items-center justify-center">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-sm p-8 border border-slate-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">
                        {{ $jenis === 'masuk' ? 'Catat Pemasukan Baru' : 'Catat Pengeluaran Baru' }}
                    </h1>
                    <p class="text-sm text-slate-500">Isi detail transaksi keuangan rumah tangga</p>
                </div>
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
                    class="text-sm font-medium text-slate-500 hover:text-slate-800 transition">
                    ← Kembali
                </a>
            </div>

            <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Transaksi</label>
                    <select name="jenis" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="masuk" {{ old('jenis', $jenis) === 'masuk' ? 'selected' : '' }}>Pemasukan (+)</option>
                        <option value="keluar" {{ old('jenis', $jenis) === 'keluar' ? 'selected' : '' }}>Pengeluaran (-)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan</label>
                    <input type="text" name="keterangan" value="{{ old('keterangan') }}" required
                        placeholder="Contoh: Gaji Bulanan / Belanja Dapur"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori') }}" required
                        placeholder="Contoh: Gaji, Konsumsi, Listrik, Tabungan"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" value="{{ old('nominal') }}" required min="1"
                        placeholder="Contoh: 150000"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <button type="submit"
                    class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg shadow-sm transition cursor-pointer mt-2">
                    Simpan Transaksi
                </button>
            </form>
        </div>
    </main>

    <!-- Komponen Alert Terpisah -->
    @include('components.alert')
</body>
</html>