<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $tahun     = $request->get('tahun', date('Y'));
        $tahunList = range(date('Y'), date('Y') - 3);

        $pemasukan   = Keuangan::where('jenis','pemasukan')
            ->whereYear('tanggal', $tahun)->orderByDesc('tanggal')->get();
        $pengeluaran = Keuangan::where('jenis','pengeluaran')
            ->whereYear('tanggal', $tahun)->orderByDesc('tanggal')->get();

        $totalPemasukan   = $pemasukan->sum('jumlah');
        $totalPengeluaran = $pengeluaran->sum('jumlah');
        $saldo            = $totalPemasukan - $totalPengeluaran;

        // Kelompokkan per kategori
        $pemasukanKategori   = $pemasukan->groupBy('kategori');
        $pengeluaranKategori = $pengeluaran->groupBy('kategori');

        return view('keuangan.index', compact(
            'pemasukan','pengeluaran','totalPemasukan','totalPengeluaran',
            'saldo','tahun','tahunList','pemasukanKategori','pengeluaranKategori'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis'      => ['required','in:pemasukan,pengeluaran'],
            'kategori'   => ['required','string'],
            'keterangan' => ['required','string','max:255'],
            'jumlah'     => ['required','numeric','min:1'],
            'tanggal'    => ['required','date'],
        ]);

        Keuangan::create([
            'jenis'        => $request->jenis,
            'kategori'     => $request->kategori,
            'keterangan'   => $request->keterangan,
            'jumlah'       => $request->jumlah,
            'tanggal'      => $request->tanggal,
            'dicatat_oleh' => Auth::id(),
        ]);

        return back()->with('success', ucfirst($request->jenis).' berhasil dicatat.');
    }

    public function destroy(Keuangan $keuangan)
    {
        $keuangan->delete();
        return back()->with('success', 'Data keuangan berhasil dihapus.');
    }
}
