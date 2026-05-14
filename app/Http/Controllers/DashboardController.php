<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user        = Auth::user();
        $bulanList   = ['Januari','Februari','Maret','April','Mei','Juni',
                        'Juli','Agustus','September','Oktober','November','Desember'];
        $bulanNow    = $bulanList[date('n') - 1];
        $tahun       = date('Y');

        $totalAnggota   = User::count();
        $totalLunas     = Pembayaran::where('bulan', $bulanNow)->where('tahun', $tahun)->where('status','lunas')->count();
        $totalBelum     = $totalAnggota - $totalLunas;
        $totalTerkumpul = Pembayaran::where('bulan', $bulanNow)->where('tahun', $tahun)->where('status','lunas')->sum('jumlah');
        $saldo          = Keuangan::saldo();

        // Tunggakan: anggota yang belum bayar bulan ini
        $sudahBayarIds = Pembayaran::where('bulan', $bulanNow)->where('tahun', $tahun)->where('status','lunas')->pluck('user_id');
        $tunggakan     = User::whereNotIn('id', $sudahBayarIds)->count();

        // Riwayat 5 pembayaran terakhir
        $riwayatTerbaru = Pembayaran::with('user')->where('status','lunas')
                            ->orderByDesc('tanggal_bayar')->limit(5)->get();

        return view('dashboard', compact(
            'user','bulanNow','tahun','totalAnggota','totalLunas',
            'totalBelum','totalTerkumpul','saldo','tunggakan','riwayatTerbaru'
        ));
    }
}
