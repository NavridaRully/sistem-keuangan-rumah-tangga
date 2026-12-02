<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalPemasukan = Transaction::where('user_id', $userId)
            ->where('jenis', 'masuk')
            ->sum('nominal');

        $totalPengeluaran = Transaction::where('user_id', $userId)
            ->where('jenis', 'keluar')
            ->sum('nominal');

        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        $transaksiTerbaru = Transaction::where('user_id', $userId)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(10)
            ->get()
            ->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'tanggal'    => Carbon::parse($item->tanggal)->format('d M Y'),
                    'keterangan' => $item->keterangan,
                    'kategori'   => $item->kategori,
                    'jenis'      => $item->jenis,
                    'nominal'    => $item->nominal,
                ];
            });

        return view('dashboard', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'transaksiTerbaru'
        ));
    }
}