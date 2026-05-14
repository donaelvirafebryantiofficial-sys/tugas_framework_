@extends('layouts.app')
@section('title','Pembayaran Kas')
@section('page-title','Pembayaran Kas')
@section('page-subtitle','Kelola pembayaran kas anggota HMIT')

@section('content')

{{-- Stat Cards --}}
<div class="grid grid-cols-3 gap-4 mb-5">
    <div class="card p-5 text-center">
        <p class="text-3xl font-black text-green-600">{{ $totalLunas }}</p>
        <p class="text-xs text-gray-400 mt-1">Sudah Lunas</p>
    </div>
    <div class="card p-5 text-center">
        <p class="text-3xl font-black text-red-500">{{ $totalBelum }}</p>
        <p class="text-xs text-gray-400 mt-1">Belum Bayar</p>
    </div>
    <div class="card p-5 text-center">
        <p class="text-xl font-black text-emerald-600">Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">Total Terkumpul</p>
    </div>
</div>

{{-- Filter Bulan & Tahun --}}
<div class="card p-4 mb-5">
    <form method="GET" action="{{ route('pembayaran.index') }}" class="flex flex-wrap gap-3 items-center">
        <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-sm font-semibold text-gray-600">Periode:</span>
        <select name="bulan" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 font-medium" style="color:#1E104E;">
            @foreach($bulanList as $b)
                <option value="{{ $b }}" {{ $bulan === $b ? 'selected' : '' }}>{{ $b }}</option>
            @endforeach
        </select>
        <select name="tahun" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 font-medium" style="color:#1E104E;">
            @foreach($tahunList as $t)
                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary py-2">Tampilkan</button>
        <span class="ml-auto text-xs text-gray-400">Periode: <strong style="color:#1E104E;">{{ $bulan }} {{ $tahun }}</strong></span>
    </form>
</div>

{{-- Tabel Pembayaran --}}
<div class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-gray-800">Daftar Pembayaran — {{ $bulan }} {{ $tahun }}</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $anggota->count() }} anggota terdaftar</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="badge-lunas">{{ $totalLunas }} Lunas</span>
            <span class="badge-belum">{{ $totalBelum }} Belum</span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="table-head">
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>NIM</th>
                    <th>Status</th>
                    <th>Tgl Bayar</th>
                    <th>Nominal</th>
                    <th>Metode</th>
                    @if(Auth::user()->role !== 'anggota')
                    <th class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($anggota as $i => $u)
                    @php
                        $bayar  = $pembayaran->get($u->id);
                        $lunas  = $bayar && $bayar->status === 'lunas';
                    @endphp
                    <tr>
                        <td class="text-gray-400 text-xs">{{ $i + 1 }}</td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0"
                                     style="background:linear-gradient(135deg,#1E104E,#3d2490);">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 text-sm">{{ $u->name }}</p>
                                    @if($u->kelas)<p class="text-xs text-gray-400">{{ $u->kelas }}</p>@endif
                                </div>
                            </div>
                        </td>
                        <td><span class="font-mono text-xs font-bold" style="color:#1E104E;">{{ $u->nim }}</span></td>
                        <td>
                            @if($lunas)
                                <span class="badge-lunas">✓ Lunas</span>
                            @else
                                <span class="badge-belum">✕ Belum</span>
                            @endif
                        </td>
                        <td class="text-gray-400 text-xs">
                            {{ $lunas && $bayar->tanggal_bayar ? $bayar->tanggal_bayar->format('d M Y') : '—' }}
                        </td>
                        <td class="{{ $lunas ? 'text-green-600 font-bold' : 'text-gray-300' }}">
                            {{ $lunas ? 'Rp ' . number_format($bayar->jumlah, 0, ',', '.') : '—' }}
                        </td>
                        <td>
                            @if($lunas)
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full font-medium">
                                    {{ ucfirst($bayar->metode ?? 'tunai') }}
                                </span>
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        @if(Auth::user()->role !== 'anggota')
                        <td class="text-center">
                            @if(!$lunas)
                                <button
                                    onclick="openModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $bulan }}', {{ $tahun }}, {{ $nominalDefault }})"
                                    class="btn-primary py-1.5 px-3 text-xs">
                                    ✓ Tandai Lunas
                                </button>
                            @else
                                <form method="POST" action="{{ route('pembayaran.batalkan') }}"
                                      onsubmit="return confirm('Batalkan status lunas {{ addslashes($u->name) }}?')">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $u->id }}">
                                    <input type="hidden" name="bulan"   value="{{ $bulan }}">
                                    <input type="hidden" name="tahun"   value="{{ $tahun }}">
                                    <button type="submit" class="btn-danger">✕ Batalkan</button>
                                </form>
                            @endif
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-12 text-gray-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p class="font-medium">Belum ada anggota terdaftar</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
        <p class="text-xs text-gray-400">{{ $anggota->count() }} anggota</p>
        <p class="text-xs font-bold" style="color:#1E104E;">
            Terkumpul: Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}
        </p>
    </div>
</div>

{{-- ===== MODAL KONFIRMASI LUNAS ===== --}}
<div id="modalLunas" class="modal-overlay" onclick="if(event.target===this) closeModal()">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 overflow-hidden">

        {{-- Header Modal --}}
        <div class="px-6 py-4 relative" style="background:linear-gradient(135deg,#1E104E,#2d1a6e);">
            <h3 class="font-bold text-white text-base">Konfirmasi Pembayaran Kas</h3>
            <p id="mNamaLabel" class="text-white/70 text-xs mt-0.5"></p>
            <button onclick="closeModal()" class="absolute top-4 right-5 text-white/60 hover:text-white text-lg leading-none">✕</button>
        </div>

        <form method="POST" action="{{ route('pembayaran.lunas') }}" class="p-5">
            @csrf
            <input type="hidden" name="user_id" id="mUserId">
            <input type="hidden" name="bulan"   id="mBulan">
            <input type="hidden" name="tahun"   id="mTahun">

            {{-- Nominal — input bebas --}}
            <div class="mb-4">
                <label class="block text-xs font-bold mb-1.5" style="color:#1E104E;">
                    Nominal Pembayaran (Rp) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-sm font-semibold pointer-events-none">Rp</span>
                    <input type="number" name="jumlah" id="mJumlah"
                        min="1" required
                        placeholder="Masukkan nominal bebas"
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 font-semibold"
                        style="color:#1E104E;">
                </div>
                <p class="text-xs text-gray-400 mt-1">Isi sesuai nominal yang dibayarkan</p>
            </div>

            {{-- Tanggal Bayar --}}
            <div class="mb-4">
                <label class="block text-xs font-bold mb-1.5" style="color:#1E104E;">
                    Tanggal Pembayaran <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" required
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
            </div>

            {{-- Metode --}}
            <div class="mb-4">
                <label class="block text-xs font-bold mb-1.5" style="color:#1E104E;">
                    Metode Pembayaran <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-4 gap-2">
                    @foreach(['tunai' => '💵 Tunai', 'transfer' => '🏦 Transfer', 'qris' => '📱 QRIS', 'lainnya' => '📋 Lainnya'] as $val => $label)
                    <label class="cursor-pointer">
                        <input type="radio" name="metode" value="{{ $val }}" class="sr-only peer" {{ $val === 'tunai' ? 'checked' : '' }}>
                        <div class="text-center text-xs py-2 px-1 rounded-xl border-2 border-gray-200 peer-checked:border-[#1E104E] peer-checked:bg-[#1E104E] peer-checked:text-white transition-all font-medium text-gray-600">
                            {{ $label }}
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Keterangan --}}
            <div class="mb-5">
                <label class="block text-xs font-bold mb-1.5" style="color:#1E104E;">Keterangan (opsional)</label>
                <input type="text" name="keterangan" placeholder="Contoh: Bayar tunai di sekretariat"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 placeholder-gray-400">
            </div>

            {{-- Tombol --}}
            <div class="flex gap-2">
                <button type="button" onclick="closeModal()"
                    class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 py-2.5 rounded-xl text-white text-sm font-bold transition-all"
                    style="background:#1E104E;"
                    onmouseover="this.style.background='#2d1a6e'"
                    onmouseout="this.style.background='#1E104E'">
                    ✓ Konfirmasi Lunas
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openModal(userId, nama, bulan, tahun, nominalDefault) {
    document.getElementById('mUserId').value    = userId;
    document.getElementById('mBulan').value     = bulan;
    document.getElementById('mTahun').value     = tahun;
    document.getElementById('mJumlah').value    = nominalDefault;
    document.getElementById('mNamaLabel').textContent = nama + ' · ' + bulan + ' ' + tahun;
    document.getElementById('modalLunas').classList.add('active');
}
function closeModal() {
    document.getElementById('modalLunas').classList.remove('active');
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
@endpush

@endsection
