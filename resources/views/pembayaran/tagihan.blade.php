@extends('layouts.app')
@section('title','Tagihan & Tunggakan')
@section('page-title','Tagihan & Tunggakan')
@section('page-subtitle','Anggota yang belum membayar kas')

@section('content')
<div class="card p-4 mb-5 flex flex-wrap gap-3 items-center">
    <form method="GET" action="{{ route('pembayaran.tagihan') }}" class="flex flex-wrap gap-2 items-center">
        <select name="bulan" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50">
            @foreach($bulanList as $b)
                <option value="{{ $b }}" {{ $bulan===$b?'selected':'' }}>{{ $b }}</option>
            @endforeach
        </select>
        <select name="tahun" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50">
            @foreach($tahunList as $t)
                <option value="{{ $t }}" {{ $tahun==$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary py-2">Tampilkan</button>
    </form>
</div>

{{-- Summary --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-5">
    <div class="card p-4">
        <p class="text-xs text-gray-400 mb-1">Total Menunggak</p>
        <p class="text-3xl font-black text-red-500">{{ $tunggakanDetail->count() }}</p>
        <p class="text-xs text-gray-400">anggota</p>
    </div>
    <div class="card p-4">
        <p class="text-xs text-gray-400 mb-1">Total Tunggakan</p>
        <p class="text-xl font-black text-red-500">Rp {{ number_format($tunggakanDetail->sum('total_tunggak'),0,',','.') }}</p>
        <p class="text-xs text-gray-400">perlu ditagih</p>
    </div>
    <div class="card p-4 col-span-2 md:col-span-1">
        <p class="text-xs text-gray-400 mb-1">Periode</p>
        <p class="text-lg font-black" style="color:#1E104E;">{{ $bulan }} {{ $tahun }}</p>
        <p class="text-xs text-gray-400">bulan aktif</p>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
        <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        <h3 class="font-bold text-gray-800">Daftar Tunggakan — {{ $bulan }} {{ $tahun }}</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr class="table-head">
                <th>No</th><th>Nama Anggota</th><th>NIM</th><th>Kelas</th>
                <th>No HP</th><th>Bulan Belum Bayar</th><th>Jml Bulan</th><th>Total Tunggakan</th>
            </tr></thead>
            <tbody>
            @forelse($tunggakanDetail as $i => $t)
            <tr>
                <td class="text-gray-400 text-xs">{{ $i+1 }}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0" style="background:linear-gradient(135deg,#1E104E,#3d2490);">{{ strtoupper(substr($t['user']->name,0,1)) }}</div>
                        <span class="font-semibold">{{ $t['user']->name }}</span>
                    </div>
                </td>
                <td><span class="font-mono text-xs font-bold" style="color:#1E104E;">{{ $t['user']->nim }}</span></td>
                <td>{{ $t['user']->kelas ?? '—' }}</td>
                <td class="text-gray-500 text-xs">{{ $t['user']->no_hp ?? '—' }}</td>
                <td>
                    <div class="flex flex-wrap gap-1">
                        @foreach($t['bulan_belum'] as $bl)
                            <span class="text-xs bg-red-100 text-red-700 px-1.5 py-0.5 rounded">{{ $bl }}</span>
                        @endforeach
                    </div>
                </td>
                <td class="text-center">
                    <span class="text-sm font-black text-red-500">{{ $t['jumlah_bulan'] }}</span>
                    <span class="text-xs text-gray-400"> bln</span>
                </td>
                <td class="font-bold text-red-600">Rp {{ number_format($t['total_tunggak'],0,',','.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-12">
                    <svg class="w-10 h-10 mx-auto mb-2 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="font-semibold text-green-600">Semua anggota sudah bayar!</p>
                    <p class="text-xs text-gray-400 mt-1">Tidak ada tunggakan bulan {{ $bulan }} {{ $tahun }}</p>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
