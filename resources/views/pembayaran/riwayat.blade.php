@extends('layouts.app')
@section('title','Riwayat Pembayaran')
@section('page-title','Riwayat Pembayaran')
@section('page-subtitle','Seluruh history pembayaran kas')

@section('content')
<div class="card overflow-hidden">
    {{-- Filter --}}
    <div class="px-5 py-4 border-b border-gray-100 flex flex-wrap gap-3 items-center">
        <form method="GET" action="{{ route('pembayaran.riwayat') }}" class="flex flex-wrap gap-2 items-center">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / NIM..."
                class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 w-44">
            <select name="bulan" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50">
                <option value="">Semua Bulan</option>
                @foreach($bulanList as $b)
                    <option value="{{ $b }}" {{ request('bulan')===$b?'selected':'' }}>{{ $b }}</option>
                @endforeach
            </select>
            <select name="tahun" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50">
                <option value="">Semua Tahun</option>
                @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ request('tahun')==$t?'selected':'' }}>{{ $t }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary py-2">Filter</button>
            @if(request()->hasAny(['cari','bulan','tahun']))
                <a href="{{ route('pembayaran.riwayat') }}" class="text-sm text-gray-400 hover:text-gray-600">Reset</a>
            @endif
        </form>
        <p class="text-xs text-gray-400 ml-auto">{{ $riwayat->total() }} data ditemukan</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr class="table-head">
                <th>No</th><th>Nama Anggota</th><th>NIM</th><th>Bulan</th>
                <th>Tgl Bayar</th><th>Nominal</th><th>Metode</th><th>Dikonfirmasi</th>
            </tr></thead>
            <tbody>
            @forelse($riwayat as $i => $r)
            <tr>
                <td class="text-gray-400 text-xs">{{ $riwayat->firstItem() + $i }}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0" style="background:linear-gradient(135deg,#1E104E,#3d2490);">{{ strtoupper(substr($r->user->name,0,1)) }}</div>
                        <span class="font-semibold">{{ $r->user->name }}</span>
                    </div>
                </td>
                <td><span class="font-mono text-xs font-bold" style="color:#1E104E;">{{ $r->user->nim }}</span></td>
                <td><span class="text-xs bg-purple-100 text-purple-700 font-semibold px-2 py-0.5 rounded-full">{{ $r->bulan }} {{ $r->tahun }}</span></td>
                <td class="text-gray-500 text-xs">{{ $r->tanggal_bayar?->format('d M Y') }}</td>
                <td class="text-green-600 font-semibold">Rp {{ number_format($r->jumlah,0,',','.') }}</td>
                <td><span class="text-xs bg-gray-100 px-2 py-0.5 rounded-full">{{ ucfirst($r->metode ?? 'tunai') }}</span></td>
                <td class="text-gray-400 text-xs">{{ $r->konfirmator?->name ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-10 text-gray-400">Belum ada riwayat pembayaran</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-gray-100">{{ $riwayat->links() }}</div>
</div>
@endsection
