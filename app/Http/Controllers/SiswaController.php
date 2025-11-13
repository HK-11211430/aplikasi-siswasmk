<?php
// app/Http/Controllers/SiswaController.php

namespace App\Http\Controllers;

use App\Models\Siswa; // Jangan lupa import Model Siswa
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan semua data siswa
    public function index()
    {
        // Mengambil data siswa terbaru dengan paginasi
        // Menggunakan latest() untuk mendapatkan data terbaru
        // dan paginate(5) untuk membatasi 5 data per halaman
        // Juga menambahkan nomor urut pada paginasi
        // request()->input('page', 1) digunakan untuk mendapatkan halaman saat ini
        // Jika tidak ada halaman yang diminta, maka defaultnya adalah 1
        $siswas = Siswa::latest()->paginate(5);
        // Menambahkan nomor urut pada paginasi
        return view('siswa.index', compact('siswas'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    // Menampilkan form untuk menambah siswa
    public function create()
    {
        return view('siswa.create');
    }

    // Menyimpan data siswa baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nis'          => 'required|unique:siswas,nis',
            'nama_lengkap' => 'required',
            'alamat'       => 'required',
        ]);

        // Membuat data siswa baru
        Siswa::create($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('siswa.index')
            ->with('success', 'Data Siswa Berhasil Ditambahkan.');
    }

    // Menampilkan form untuk mengedit siswa
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    // Memperbarui data siswa
    public function update(Request $request, Siswa $siswa)
    {
        // Validasi input
        $request->validate([
            'nis'          => 'required',
            'nama_lengkap' => 'required',
            'alamat'       => 'required',
        ]);

        // Update data siswa
        $siswa->update($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('siswa.index')
            ->with('success', 'Data Siswa Berhasil Diperbarui.');
    }

    // Menghapus data siswa
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('siswa.index')
            ->with('success', 'Data Siswa Berhasil Dihapus.');
    }
};
