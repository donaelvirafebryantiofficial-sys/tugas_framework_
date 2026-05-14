@extends('layouts.app')
@section('title','Data Anggota')
@section('page-title','Data Anggota')
@section('page-subtitle','Kelola data anggota HMIT')

@section('content')
<div class="flex items-center justify-between mb-5">
    <p class="text-sm text-gray-500">Total <strong>{{ $anggota->count() }}</strong> anggota</p>
    @if(Auth::user()->role !== 'anggota')
    <button onclick="document.getElementById('modalTambah').classList.add('active')" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah Anggota
    </button>
    @endif
</div>

<div class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
        <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        <input type="text" id="cariAnggota" placeholder="Cari nama atau NIM..."
            class="flex-1 text-sm bg-transparent border-none outline-none placeholder-gray-400">
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr class="table-head">
                <th>No</th><th>Nama Anggota</th><th>NIM</th><th>Kelas</th><th>Prodi</th><th>No HP</th><th>Role</th>
                @if(Auth::user()->role !== 'anggota') <th class="text-center">Aksi</th> @endif
            </tr></thead>
            <tbody id="bodyAnggota">
            @forelse($anggota as $i => $u)
            <tr class="anggota-row">
                <td class="text-gray-400 text-xs">{{ $i+1 }}</td>
                <td>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0" style="background:linear-gradient(135deg,#1E104E,#3d2490);">{{ strtoupper(substr($u->name,0,1)) }}</div>
                        <span class="font-semibold text-gray-800">{{ $u->name }}</span>
                    </div>
                </td>
                <td><span class="font-mono text-xs font-bold" style="color:#1E104E;">{{ $u->nim }}</span></td>
                <td>{{ $u->kelas ?? '—' }}</td>
                <td>{{ $u->prodi ?? '—' }}</td>
                <td>{{ $u->no_hp ?? '—' }}</td>
                <td>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full
                        {{ $u->role==='bendahara' ? 'bg-yellow-100 text-yellow-800' : ($u->role==='admin' ? 'bg-red-100 text-red-800' : 'bg-purple-100 text-purple-800') }}">
                        {{ ucfirst($u->role) }}
                    </span>
                </td>
                @if(Auth::user()->role !== 'anggota')
                <td class="text-center">
                    <div class="flex items-center justify-center gap-2">
                        <button onclick='openEdit(@json($u))' class="text-xs font-semibold px-3 py-1.5 rounded-lg border transition-all hover:bg-gray-50" style="color:#1E104E; border-color:#1E104E;">Edit</button>
                        <form method="POST" action="{{ route('anggota.destroy', $u) }}" onsubmit="return confirm('Hapus anggota {{ addslashes($u->name) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-10 text-gray-400">Belum ada anggota</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah --}}
<div id="modalTambah" class="modal-overlay" onclick="if(event.target===this)this.classList.remove('active')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between" style="background:linear-gradient(135deg,#1E104E,#2d1a6e);">
            <h3 class="font-bold text-white">Tambah Anggota Baru</h3>
            <button onclick="document.getElementById('modalTambah').classList.remove('active')" class="text-white/60 hover:text-white">✕</button>
        </div>
        <form method="POST" action="{{ route('anggota.store') }}" class="p-6">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Nama Lengkap *</label>
                    <input type="text" name="name" required placeholder="Nama lengkap" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">NIM *</label>
                    <input type="text" name="nim" required placeholder="NIM" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">No HP</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Kelas</label>
                    <input type="text" name="kelas" placeholder="Contoh: TI-2A" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Prodi</label>
                    <input type="text" name="prodi" placeholder="Teknik Informatika" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Role *</label>
                    <select name="role" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                        <option value="anggota">Anggota</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Password *</label>
                    <input type="password" name="password" required placeholder="Min. 6 karakter" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
            </div>
            <div class="flex gap-2 mt-5">
                <button type="button" onclick="document.getElementById('modalTambah').classList.remove('active')" class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="btn-primary flex-1 justify-center py-2.5">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modalEdit" class="modal-overlay" onclick="if(event.target===this)this.classList.remove('active')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between" style="background:linear-gradient(135deg,#1E104E,#2d1a6e);">
            <h3 class="font-bold text-white">Edit Data Anggota</h3>
            <button onclick="document.getElementById('modalEdit').classList.remove('active')" class="text-white/60 hover:text-white">✕</button>
        </div>
        <form method="POST" id="formEdit" class="p-6">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Nama Lengkap *</label>
                    <input type="text" name="name" id="editName" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">NIM *</label>
                    <input type="text" name="nim" id="editNim" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">No HP</label>
                    <input type="text" name="no_hp" id="editNoHp" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Kelas</label>
                    <input type="text" name="kelas" id="editKelas" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Prodi</label>
                    <input type="text" name="prodi" id="editProdi" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Role *</label>
                    <select name="role" id="editRole" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                        <option value="anggota">Anggota</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" style="color:#1E104E;">Password Baru <span class="text-gray-400 font-normal">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" placeholder="Password baru" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50">
                </div>
            </div>
            <div class="flex gap-2 mt-5">
                <button type="button" onclick="document.getElementById('modalEdit').classList.remove('active')" class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="btn-primary flex-1 justify-center py-2.5">Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEdit(u) {
    document.getElementById('formEdit').action = '/anggota/' + u.id;
    document.getElementById('editName').value  = u.name;
    document.getElementById('editNim').value   = u.nim;
    document.getElementById('editNoHp').value  = u.no_hp || '';
    document.getElementById('editKelas').value = u.kelas || '';
    document.getElementById('editProdi').value = u.prodi || '';
    document.getElementById('editRole').value  = u.role;
    document.getElementById('modalEdit').classList.add('active');
}
// Search
document.getElementById('cariAnggota').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.anggota-row').forEach(r => {
        r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@endpush
@endsection
