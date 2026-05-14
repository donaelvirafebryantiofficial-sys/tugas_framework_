@extends('layouts.app')
@section('title','Laporan Keuangan')
@section('page-title','Laporan Keuangan')
@section('page-subtitle','Pemasukan dan pengeluaran kas HMIT')

@section('content')
{{-- Filter tahun --}}
<div class="card p-4 mb-5 flex flex-wrap gap-3 items-center justify-between">
    <form method="GET" action="{{ route('keuangan.index') }}" class="flex gap-2 items-center">
        <select name="tahun" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50">
            @foreach($tahunList as $t)
                <option value="{{ $t }}" {{ $tahun==$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary py-2">Tampilkan</button>
    </form>
    @if(Auth::user()->role !== 'anggota')
    <button onclick="document.getElementById('modalCatat').classList.add('active')" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Catat Transaksi
    </button>
    @endif
</div>

{{-- Ringkasan --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="card p-5">
        <p class="text-xs text-gray-400 mb-1">Total Pemasukan</p>
        <p class="text-xl font-black text-green-600">Rp {{ number_format($totalPemasukan,0,',','.') }}</p>
    </div>
    <div class="card p-5">
        <p class="text-xs text-gray-400 mb-1">Total Pengeluaran</p>
        <p class="text-xl font-black text-red-500">Rp {{ number_format($totalPengeluaran,0,',','.') }}</p>
    </div>
    <div class="card p-5" style="background:linear-gradient(135deg,#1E104E,#2d1a6e);">
        <p class="text-xs text-white/60 mb-1">Saldo Kas</p>
        <p class="text-xl font-black text-yellow-300">Rp {{ number_format($saldo,0,',','.') }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    {{-- Pemasukan --}}
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
            <div class="w-3 h-3 rounded-full bg-green-500"></div>
            <h3 class="font-bold text-gray-800">Pemasukan</h3>
            <span class="ml-auto text-sm font-bold text-green-600">Rp {{ number_format($totalPemasukan,0,',','.') }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr class="table-head">
                    <th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Jumlah</th>
                    @if(Auth::user()->role !== 'anggota') <th></th> @endif
                </tr></thead>
                <tbody>
                @forelse($pemasukan as $p)
                <tr>
                    <td class="text-xs text-gray-400">{{ $p->tanggal->format('d M Y') }}</td>
                    <td><span class="text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full">{{ str_replace('_',' ',ucfirst($p->kategori)) }}</span></td>
                    <td class="text-gray-600 text-xs">{{ $p->keterangan }}</td>
                    <td class="text-green-600 font-semibold text-sm">Rp {{ number_format($p->jumlah,0,',','.') }}</td>
                    @if(Auth::user()->role !== 'anggota')
                    <td>
                        <form method="POST" action="{{ route('keuangan.destroy',$p) }}" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 text-xs">✕</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-6 text-gray-400 text-sm">Belum ada pemasukan</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pengeluaran --}}
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
            <div class="w-3 h-3 rounded-full bg-red-500"></div>
            <h3 class="font-bold text-gray-800">Pengeluaran</h3>
            <span class="ml-auto text-sm font-bold text-red-500">Rp {{ number_format($totalPengeluaran,0,',','.') }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr class="table-head">
                    <th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Jumlah</th>
                    @if(Auth::user()->role !== 'anggota') <th></th> @endif
                </tr></thead>
                <tbody>
                @forelse($pengeluaran as $p)
                <tr>
                    <td class="text-xs text-gray-400">{{ $p->tanggal->format('d M Y') }}</td>
                    <td><span class="text-xs bg-red-100 text-red-700 font-semibold px-2 py-0.5 rounded-full">{{ str_replace('_',' ',ucfirst($p->kategori)) }}</span></td>
                    <td class="text-gray-600 text-xs">{{ $p->keterangan }}</td>
                    <td class="text-red-500 font-semibold text-sm">Rp {{ number_format($p->jumlah,0,',','.') }}</td>
                    @if(Auth::user()->role !== 'anggota')
                    <td>
                        <form method="POST" action="{{ route('keuangan.destroy',$p) }}" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 text-xs">✕</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-6 text-gray-400 text-sm">Belum ada pengeluaran</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Catat --}}
<div id="modalCatat" class="modal-overlay" onclick="if(event.target===this)this.classList.remove('active')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 overflow-hidden">
        <div class="px-6 py-4 border-b" style="background:linear-gradient(135deg,#1E104E,#2d1a6e);">
            <h3 class="font-bold text-white">Catat Transaksi</h3>
            <button onclick="document.getElementById('modalCatat').classList.remove('active')" class="absolute top-4 right-5 text-white/60 hover:text-white">✕</button>
        </div>
        <form method="POST" action="{{ route('keuangan.store') }}" class="p-5">
            @csrf
            <div class="mb-3">
                <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Jenis *</label>
                <select name="jenis" id="jenisSelect" onchange="updateKategori()" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Kategori *</label>
                <select name="kategori" id="kategoriSelect" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                    <option value="kas_anggota">Kas Anggota</option>
                    <option value="donasi">Donasi</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Keterangan *</label>
                <input type="text" name="keterangan" required placeholder="Deskripsi transaksi" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
            </div>
            <div class="mb-3">
                <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Jumlah (Rp) *</label>
                <input type="number" name="jumlah" required min="1" placeholder="0" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Tanggal *</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="document.getElementById('modalCatat').classList.remove('active')" class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="btn-primary flex-1 justify-center py-2.5">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const kategoriPemasukan   = ['kas_anggota','donasi','lainnya'];
const kategoriPengeluaran = ['kegiatan','konsumsi_rapat','cetak_banner','lainnya'];
const labelMap = {
    kas_anggota:'Kas Anggota', donasi:'Donasi',
    kegiatan:'Kegiatan Himpunan', konsumsi_rapat:'Konsumsi Rapat',
    cetak_banner:'Cetak Banner', lainnya:'Lainnya'
};
function updateKategori() {
    const jenis = document.getElementById('jenisSelect').value;
    const sel   = document.getElementById('kategoriSelect');
    const list  = jenis === 'pemasukan' ? kategoriPemasukan : kategoriPengeluaran;
    sel.innerHTML = list.map(k => `<option value="${k}">${labelMap[k]}</option>`).join('');
}
</script>
@endpush
@endsection
