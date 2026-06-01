<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MasterData\KategoriPrestasi;
use Illuminate\Http\Request;

class KategoriPrestasiController extends Controller
{
    /**
     * Tampilkan daftar kategori prestasi
     */
    public function index()
    {
        $kategori = KategoriPrestasi::withCount('prestasi')
            ->orderBy('nama_kategori')
            ->paginate(10);
        
        return view('master-data.kategori-prestasi.index', compact('kategori'));
    }

    /**
     * Tampilkan form tambah kategori
     */
    public function create()
    {
        return view('master-data.kategori-prestasi.create');
    }

    /**
     * Simpan data kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori_prestasi|max:100',
            'deskripsi' => 'nullable',
        ]);

        KategoriPrestasi::create($request->all());

        return redirect()->route('master-data.kategori-prestasi.index')
            ->with('success', 'Kategori prestasi berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail kategori
     */
    public function show(KategoriPrestasi $kategoriPrestasi)
    {
        return view('master-data.kategori-prestasi.show', compact('kategoriPrestasi'));
    }

    /**
     * Tampilkan form edit kategori
     */
    public function edit(KategoriPrestasi $kategoriPrestasi)
    {
        return view('master-data.kategori-prestasi.edit', compact('kategoriPrestasi'));
    }

    /**
     * Update data kategori
     */
    public function update(Request $request, KategoriPrestasi $kategoriPrestasi)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategori_prestasi,nama_kategori,' . $kategoriPrestasi->id,
            'deskripsi' => 'nullable',
        ]);

        $kategoriPrestasi->update($request->all());

        return redirect()->route('master-data.kategori-prestasi.index')
            ->with('success', 'Kategori prestasi berhasil diperbarui.');
    }

    /**
     * Hapus kategori
     */
    public function destroy(KategoriPrestasi $kategoriPrestasi)
    {
        if ($kategoriPrestasi->prestasi()->exists()) {
            return redirect()->route('master-data.kategori-prestasi.index')
                ->with('error', 'Kategori masih memiliki data prestasi.');
        }

        $kategoriPrestasi->delete();

        return redirect()->route('master-data.kategori-prestasi.index')
            ->with('success', 'Kategori prestasi berhasil dihapus.');
    }
}