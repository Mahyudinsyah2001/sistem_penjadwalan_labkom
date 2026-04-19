<?php

namespace App\Http\Controllers;

use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class TahunAkademikController extends Controller
{
    public function index()
    {
        $tahun_akademik = TahunAkademik::all();
        return view('tahun_akademik.index', compact('tahun_akademik'));
    }

    public function create()
    {
        return view('tahun_akademik.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required',
            'is_aktif' => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama tahun_akademik harus diisi',
        ]);

        // Jika semester ini di-set aktif, nonaktifkan semester lain
        if ($request->has('is_aktif') && $request->is_aktif) {
            TahunAkademik::query()->update(['is_aktif' => false]);
            $validatedData['is_aktif'] = true;
        } else {
            $validatedData['is_aktif'] = false;
        }

        TahunAkademik::create($validatedData);

        return redirect()->route('tahun_akademik.index')->with('success', 'Data tahun_akademik berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tahun_akademik = TahunAkademik::find($id);
        return view('tahun_akademik.edit', compact('tahun_akademik'));
    }

    public function update(Request $request, $id)
    {

        $validatedData = $request->validate([
            'nama' => 'required',
            'is_aktif' => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama tahun_akademik harus diisi',

        ]);

        // Jika semester ini di-set aktif, nonaktifkan semester lain
        if ($request->has('is_aktif') && $request->is_aktif) {
            TahunAkademik::query()->update(['is_aktif' => false]);
            $validatedData['is_aktif'] = true;
        } else {
            $validatedData['is_aktif'] = false;
        }

        $tahun_akademik = TahunAkademik::find($id);
        $tahun_akademik->update($validatedData);

        // Redirect dengan pesan sukses
        return redirect()->route('tahun_akademik.index')->with('success', 'Data tahun_akademik berhasil diperbarui!');
    }

    public function destroy($id)
    {

        $tahun_akademik = TahunAkademik::find($id);
        $tahun_akademik->delete();

        return redirect()->route('tahun_akademik.index')->with('success', 'Data tahun_akademik berhasil dihapus!');
    }
}
