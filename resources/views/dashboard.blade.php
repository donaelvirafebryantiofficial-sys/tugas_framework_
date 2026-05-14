@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('page-subtitle', 'Selamat datang di Pembayaran Uang Kas')
@section('content')
{{-- Welcome --}}
<div class="rounded-2xl p-6 mb-6 text-white relative overflow-hidden" style="background:linear-gradient(135deg,#1E104E,#3d2490);">
    <div class="absolute top-0 right-0 w-48 h-48 rounded-full opacity-10" style="background:white;transform:translate(30%,-30%);"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-white/70 text-sm">Selamat Datang 👋</p>
            <h2 class="text-2xl font-black mt-0.5">di Pembayaran Uang Kas</h2>
            <div class="flex flex-wrap gap-3 mt-2 text-xs text-white/70">
                <span>NIM: <strong class="text-white">{{ $user->nim }}</strong></span>
                @if($user->kelas) <span>Kelas: <strong class="text-white">{{ $user->kelas }}</strong></span> @endif
                @if($user->prodi) <span>{{ $user->prodi }}</span> @endif
            </div>
        </div>
        <div class="bg-white/15 rounded-xl px-5 py-3 text-center">
            <p class="text-white/70 text-xs">Saldo Kas</p>
            <p class="text-2xl font-black text-yellow-300">Rp {{ number_format($saldo,0,',','.') }}</p>
            <p class="text-white/60 text-xs mt-0.5">{{ $bulanNow }} {{ $tahun }}</p>
        </div>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card p-5">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-400 font-medium">Total Anggota</p>
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#ede9fe;">
                <svg class="w-4 h-4" style="color:#1E104E;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <p class="text-3xl font-black" style="color:#1E104E;">{{ $totalAnggota }}</p>
        <p class="text-xs text-gray-400 mt-1">orang terdaftar</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-400 font-medium">Sudah Bayar</p>
            <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="text-3xl font-black text-green-600">{{ $totalLunas }}</p>
        <p class="text-xs text-gray-400 mt-1">bulan {{ $bulanNow }}</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-400 font-medium">Belum Bayar</p>
            <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
        <p class="text-3xl font-black text-red-500">{{ $totalBelum }}</p>
        <p class="text-xs text-gray-400 mt-1">perlu ditagih</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-400 font-medium">Terkumpul</p>
            <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="text-xl font-black text-emerald-600">Rp {{ number_format($totalTerkumpul,0,',','.') }}</p>
        <p class="text-xs text-gray-400 mt-1">bulan ini</p>
    </div>
</div>

{{-- Riwayat Terbaru + Notifikasi --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Riwayat --}}
    <div class="card lg:col-span-2 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-800">Pembayaran Terbaru</h3>
            <a href="{{ route('pembayaran.riwayat') }}" class="text-xs font-semibold hover:underline" style="color:#1E104E;">Lihat semua →</a>
        </div>
        <table class="w-full">
            <thead><tr class="table-head">
                <th>Nama</th><th>Bulan</th><th>Jumlah</th><th>Metode</th><th>Tgl Bayar</th>
            </tr></thead>
            <tbody>
                @forelse($riwayatTerbaru as $r)
                <tr>
                    <td class="font-semibold">{{ $r->user->name }}</td>
                    <td>{{ $r->bulan }} {{ $r->tahun }}</td>
                    <td class="text-green-600 font-semibold">Rp {{ number_format($r->jumlah,0,',','.') }}</td>
                    <td><span class="text-xs bg-gray-100 px-2 py-0.5 rounded-full">{{ ucfirst($r->metode ?? 'tunai') }}</span></td>
                    <td class="text-gray-400 text-xs">{{ $r->tanggal_bayar?->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-8 text-gray-400 text-sm">Belum ada pembayaran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Notifikasi / Tunggakan --}}
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">Notifikasi</h3>
        </div>
        <div class="p-4 flex flex-col gap-3">
            @if($tunggakan > 0)
            <div class="rounded-xl bg-red-50 border border-red-200 p-3">
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-red-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <div>
                        <p class="text-xs font-bold text-red-700">{{ $tunggakan }} anggota belum bayar</p>
                        <p class="text-xs text-red-500 mt-0.5">Bulan {{ $bulanNow }} {{ $tahun }}</p>
                        <a href="{{ route('pembayaran.tagihan') }}" class="text-xs font-semibold text-red-600 hover:underline mt-1 block">Lihat tagihan →</a>
                    </div>
                </div>
            </div>
            @else
            <div class="rounded-xl bg-green-50 border border-green-200 p-3">
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-green-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                    <div>
                        <p class="text-xs font-bold text-green-700">Semua sudah bayar!</p>
                        <p class="text-xs text-green-500 mt-0.5">Bulan {{ $bulanNow }} {{ $tahun }}</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="rounded-xl p-3" style="background:rgba(30,16,78,0.05); border:1px solid rgba(30,16,78,0.1);">
                <p class="text-xs font-bold mb-1" style="color:#1E104E;">Info Jatuh Tempo</p>
                <p class="text-xs text-gray-500">Pembayaran kas bulan <strong>{{ $bulanNow }}</strong> jatuh tempo akhir bulan ini.</p>
            </div>

            <div class="rounded-xl bg-blue-50 border border-blue-200 p-3">
                <p class="text-xs font-bold text-blue-700 mb-1">Saldo Kas Saat Ini</p>
                <p class="text-lg font-black" style="color:#1E104E;">Rp {{ number_format($saldo,0,',','.') }}</p>
                <a href="{{ route('keuangan.index') }}" class="text-xs font-semibold text-blue-600 hover:underline mt-1 block">Lihat laporan →</a>
            </div>
        </div>
    </div>
</div>
@endsection
