<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    // Definisi bulan sebagai konstanta agar bisa dipakai di semua method
    private function getBulanList(): array
    {
        return [
            'Januari','Februari','Maret','April','Mei','Juni',
            'Juli','Agustus','September','Oktober','November','Desember'
        ];
    }

    // ─── Halaman Pembayaran Kas ───────────────────────────────────────────────
    public function index(Request $request)
    {
        $bulanList = $this->getBulanList();
        $bulan     = $request->get('bulan', $bulanList[date('n') - 1]);
        $tahun     = $request->get('tahun', date('Y'));
        $tahunList = range(date('Y'), date('Y') - 3);

        $anggota    = User::orderBy('name')->get();
        $pembayaran = Pembayaran::with('user', 'konfirmator')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()
            ->keyBy('user_id');

        $totalLunas     = $pembayaran->where('status', 'lunas')->count();
        $totalBelum     = $anggota->count() - $totalLunas;
        $totalTerkumpul = $pembayaran->where('status', 'lunas')->sum('jumlah');

        // Nominal default kas — bisa diubah dari pengaturan, default 50000
        $nominalDefault = 50000;

        return view('pembayaran.index', compact(
            'anggota', 'pembayaran', 'bulan', 'tahun',
            'bulanList', 'tahunList',
            'totalLunas', 'totalBelum', 'totalTerkumpul',
            'nominalDefault'
        ));
    }

    // ─── Tandai Lunas ────────────────────────────────────────────────────────
    public function tandaiLunas(Request $request)
    {
        $request->validate([
            'user_id'       => ['required', 'exists:users,id'],
            'bulan'         => ['required', 'string'],
            'tahun'         => ['required', 'integer'],
            'jumlah'        => ['required', 'numeric', 'min:1'],
            'tanggal_bayar' => ['required', 'date'],
            'metode'        => ['required', 'in:tunai,transfer,qris,lainnya'],
            'keterangan'    => ['nullable', 'string', 'max:255'],
        ], [
            'jumlah.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah.min'      => 'Nominal harus lebih dari 0.',
        ]);

        Pembayaran::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'bulan'   => $request->bulan,
                'tahun'   => $request->tahun,
            ],
            [
                'jumlah'            => $request->jumlah,
                'status'            => 'lunas',
                'tanggal_bayar'     => $request->tanggal_bayar,
                'metode'            => $request->metode,
                'keterangan'        => $request->keterangan,
                'dikonfirmasi_oleh' => Auth::id(),
            ]
        );

        // Catat otomatis ke laporan keuangan
        $user = User::findOrFail($request->user_id);
        Keuangan::create([
            'jenis'        => 'pemasukan',
            'kategori'     => 'kas_anggota',
            'keterangan'   => 'Kas ' . $request->bulan . ' ' . $request->tahun . ' — ' . $user->name,
            'jumlah'       => $request->jumlah,
            'tanggal'      => $request->tanggal_bayar,
            'dicatat_oleh' => Auth::id(),
        ]);

        return back()->with('success', 'Pembayaran ' . $user->name . ' sebesar Rp ' . number_format($request->jumlah, 0, ',', '.') . ' berhasil dikonfirmasi lunas.');
    }

    // ─── Batalkan Lunas ──────────────────────────────────────────────────────
    public function batalkan(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'bulan'   => ['required', 'string'],
            'tahun'   => ['required', 'integer'],
        ]);

        Pembayaran::where('user_id', $request->user_id)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->update([
                'status'            => 'belum',
                'tanggal_bayar'     => null,
                'dikonfirmasi_oleh' => null,
            ]);

        return back()->with('success', 'Status pembayaran berhasil diubah menjadi belum bayar.');
    }

    // ─── Riwayat Pembayaran ──────────────────────────────────────────────────
    public function riwayat(Request $request)
    {
        $bulanList = $this->getBulanList();
        $tahunList = range(date('Y'), date('Y') - 3);

        $query = Pembayaran::with('user', 'konfirmator')->where('status', 'lunas');

        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('cari')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->cari . '%')
                  ->orWhere('nim', 'like', '%' . $request->cari . '%');
            });
        }

        $riwayat = $query->orderByDesc('tanggal_bayar')->paginate(15)->withQueryString();

        return view('pembayaran.riwayat', compact('riwayat', 'bulanList', 'tahunList'));
    }

    // ─── Tagihan & Tunggakan ─────────────────────────────────────────────────
    public function tagihan(Request $request)
    {
        $bulanList = $this->getBulanList();
        $tahunList = range(date('Y'), date('Y') - 3);
        $bulan     = $request->get('bulan', $bulanList[date('n') - 1]);
        $tahun     = $request->get('tahun', date('Y'));

        $sudahBayarIds = Pembayaran::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('status', 'lunas')
            ->pluck('user_id');

        $tunggakan = User::whereNotIn('id', $sudahBayarIds)->orderBy('name')->get();

        // Bulan yang sudah lewat di tahun ini (untuk hitung tunggakan)
        $semuaBulan = [];
        foreach (range(1, (int) date('n')) as $n) {
            $semuaBulan[] = $bulanList[$n - 1];
        }

        $tunggakanDetail = $tunggakan->map(function ($user) use ($semuaBulan, $tahun) {
            $lunasBulan = Pembayaran::where('user_id', $user->id)
                ->where('tahun', $tahun)
                ->where('status', 'lunas')
                ->pluck('bulan')
                ->toArray();

            $belumBulan = array_values(array_diff($semuaBulan, $lunasBulan));

            return [
                'user'          => $user,
                'jumlah_bulan'  => count($belumBulan),
                'total_tunggak' => count($belumBulan) * 50000,
                'bulan_belum'   => $belumBulan,
            ];
        });

        return view('pembayaran.tagihan', compact(
            'tunggakanDetail', 'bulan', 'tahun', 'bulanList', 'tahunList'
        ));
    }
}
