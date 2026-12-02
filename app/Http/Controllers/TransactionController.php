<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $jenis  = $request->query('jenis');

        $query = Transaction::where('user_id', Auth::id());

        // Filter pencarian berdasarkan keterangan atau kategori
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan jenis transaksi (masuk / keluar)
        if (in_array($jenis, ['masuk', 'keluar'])) {
            $query->where('jenis', $jenis);
        }

        // Hitung ringkasan sesuai hasil filter saat ini
        $totalFiltered = (clone $query)->sum('nominal');

        // Pagination 10 data per halaman dengan mempertahankan parameter query filter
        $transactions = $query->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact(
            'transactions',
            'search',
            'jenis',
            'totalFiltered'
        ));
    }

    public function create(Request $request)
    {
        $jenis = $request->query('jenis', 'masuk');
        return view('transactions.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal'    => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:255'],
            'kategori'   => ['required', 'string', 'max:100'],
            'jenis'      => ['required', 'in:masuk,keluar'],
            'nominal'    => ['required', 'numeric', 'min:1'],
        ]);

        $data['user_id'] = Auth::id();

        Transaction::create($data);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat!');
    }

    public function edit(Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'tanggal'    => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:255'],
            'kategori'   => ['required', 'string', 'max:100'],
            'jenis'      => ['required', 'in:masuk,keluar'],
            'nominal'    => ['required', 'numeric', 'min:1'],
        ]);

        $transaction->update($data);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        $transaction->delete();

        return back()->with('success', 'Transaksi berhasil dihapus!');
    }
}