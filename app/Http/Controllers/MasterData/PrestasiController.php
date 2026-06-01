<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MasterData\KategoriPrestasi;
use App\Models\MasterData\Prestasi;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    /**
     * Tampilkan daftar prestasi
     */
    public function index(Request $request)
    {
        $query = Prestasi::with('kategori');

        if ($request->has('search') && !empty($request->search)) {
            $query->where('nama_prestasi', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kategori') && !empty($request->kategori)) {
            $query->where('kategori_id', $request->kategori);
        }

        $prestasi = $query->orderBy('nama_prestasi')->paginate(15);
        $kategoriList = KategoriPrestasi::all();

        return view('master-data.prestasi.index', compact('prestasi', 'kategoriList'));
    }

    /**
     * Tampilkan form tambah prestasi
     */
    public function create()
    {
        $kategoriList = KategoriPrestasi::all();
        return view('master-data.prestasi.create', compact('kategoriList'));
    }

    /**
     * Simpan data prestasi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_prestasi,id',
            'nama_prestasi' => 'required|max:255',
            'point' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
        ]);

        Prestasi::create($request->all());

        return redirect()->route('master-data.prestasi.index')
            ->with('success', 'Jenis prestasi berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail prestasi
     */
    public function show(Prestasi $prestasi)
    {
        return view('master-data.prestasi.show', compact('prestasi'));
    }

    /**
     * Tampilkan form edit prestasi
     */
    public function edit(Prestasi $prestasi)
    {
        $kategoriList = KategoriPrestasi::all();
        return view('master-data.prestasi.edit', compact('prestasi', 'kategoriList'));
    }

    /**
     * Update data prestasi
     */
    public function update(Request $request, Prestasi $prestasi)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_prestasi,id',
            'nama_prestasi' => 'required|max:255',
            'point' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
        ]);

        $prestasi->update($request->all());

        return redirect()->route('master-data.prestasi.index')
            ->with('success', 'Jenis prestasi berhasil diperbarui.');
    }

    /**
     * Hapus prestasi
     */
    public function destroy(Prestasi $prestasi)
    {
        if ($prestasi->inputPrestasi()->exists()) {
            return redirect()->route('master-data.prestasi.index')
                ->with('error', 'Prestasi sudah pernah digunakan.');
        }

        $prestasi->delete();

        return redirect()->route('master-data.prestasi.index')
            ->with('success', 'Jenis prestasi berhasil dihapus.');
    }
}