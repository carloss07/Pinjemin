<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $role = trim((string) $request->query('role', ''));
        $status = trim((string) $request->query('status', ''));

        $query = Mahasiswa::query()->withCount('peminjaman');

        if ($role !== '') {
            $query->where('role', $role);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nim', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%")
                    ->orWhere('prodi', 'like', "%{$cari}%");
            });
        }

        $users = $query->orderBy('nim')->get();

        return view('Mahasiswa', [
            'users' => $users,
            'cari' => $cari,
            'filterRole' => $role,
            'filterStatus' => $status,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nim' => ['required', 'string', 'max:30', 'unique:mahasiswa,nim'],
            'telepon' => ['nullable', 'string', 'max:25'],
            'email' => ['required', 'email', 'max:120', 'unique:mahasiswa,email'],
            'role' => ['required', 'in:admin,mahasiswa'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'prodi' => ['nullable', 'string', 'max:100'],
        ]);

        Mahasiswa::create($data);

        return redirect('/Mahasiswa')->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nim' => ['required', 'string', 'max:30', 'unique:mahasiswa,nim,' . $mahasiswa->id],
            'telepon' => ['nullable', 'string', 'max:25'],
            'email' => ['required', 'email', 'max:120', 'unique:mahasiswa,email,' . $mahasiswa->id],
            'role' => ['required', 'in:admin,mahasiswa'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'prodi' => ['nullable', 'string', 'max:100'],
        ]);

        $mahasiswa->update($data);

        return redirect('/Mahasiswa')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect('/Mahasiswa')->with('success', 'Data pengguna berhasil dihapus.');
    }
}