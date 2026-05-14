<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = User::orderBy('name')->get();
        return view('anggota.index', compact('anggota'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'      => ['required','string','max:20','unique:users,nim'],
            'name'     => ['required','string','max:100'],
            'kelas'    => ['nullable','string','max:20'],
            'prodi'    => ['nullable','string','max:100'],
            'no_hp'    => ['nullable','string','max:20'],
            'role'     => ['required','in:anggota,bendahara,admin'],
            'password' => ['required','string','min:6'],
        ], [
            'nim.unique' => 'NIM sudah terdaftar.',
        ]);

        User::create([
            'nim'      => $request->nim,
            'name'     => $request->name,
            'kelas'    => $request->kelas,
            'prodi'    => $request->prodi,
            'no_hp'    => $request->no_hp,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function update(Request $request, User $anggota)
    {
        $request->validate([
            'nim'   => ['required','string','max:20','unique:users,nim,'.$anggota->id],
            'name'  => ['required','string','max:100'],
            'kelas' => ['nullable','string','max:20'],
            'prodi' => ['nullable','string','max:100'],
            'no_hp' => ['nullable','string','max:20'],
            'role'  => ['required','in:anggota,bendahara,admin'],
        ]);

        $data = $request->only(['nim','name','kelas','prodi','no_hp','role']);
        if ($request->filled('password')) {
            $request->validate(['password' => ['min:6']]);
            $data['password'] = Hash::make($request->password);
        }

        $anggota->update($data);
        return back()->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(User $anggota)
    {
        $anggota->delete();
        return back()->with('success', 'Anggota berhasil dihapus.');
    }
}
