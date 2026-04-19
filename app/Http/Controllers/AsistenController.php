<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\DataAsisten;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AsistenController extends Controller
{
    public function index()
    {
        $asistens = DataAsisten::orderBy('created_at', 'asc')->get();
        return view('data_asisten.index', compact('asistens'));
    }
    public function profil()
    {
        $asisten = DataAsisten::where('user_id', Auth::id())->with('user')->first();
        return view('data_asisten.profil', compact('asisten'));
    }
    public function create()
    {
        return view('data_asisten.create');
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'fakultas' => 'required',
            'telepon' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ], [
            'nama.required' => 'Nama harus diisi',
            'nim.required' => 'nim harus diisi',
            'prodi.required' => 'Prodi harus diisi',
            'fakultas.required' => 'Fakultas harus diisi',
            'telepon.required' => 'Telepon harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);
        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $validatedData['nama'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'roles' => 'asisten',
            ]);
            DataAsisten::create([
                'user_id' => $user->id,
                'nama' => $validatedData['nama'],
                'nim' => $validatedData['nim'],
                'prodi' => $validatedData['prodi'],
                'fakultas' => $validatedData['fakultas'],
                'telepon' => $validatedData['telepon'],
                'aktif' => $request->has('aktif') ? (bool)$request->aktif : true,
            ]);
            DB::commit();
            return redirect()->route('data_asistens.index')->with('success', 'Data Asisten berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan saat menambahkan data. Silakan coba lagi.']);
        }
    }
    public function edit($id)
    {
        $asisten = DataAsisten::findOrFail($id);
        return view('data_asisten.edit', compact('asisten'));
    }
    public function update(Request $request, $id)
    {
        $asisten = DataAsisten::findOrFail($id);
        $user = User::findOrFail($asisten->user_id);
        $validatedData = $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'fakultas' => 'required',
            'telepon' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ], [
            'nama.required' => 'Nama harus diisi',
            'nim.required' => 'nim harus diisi',
            'prodi.required' => 'Prodi harus diisi',
            'fakultas.required' => 'Fakultas harus diisi',
            'telepon.required' => 'Telepon harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'password.min' => 'Password minimal 6 karakter',
        ]);
        $user->update([
            'name' => $validatedData['nama'],
            'email' => $validatedData['email'],
            'password' => $request->password ? Hash::make($validatedData['password']) : $user->password,
        ]);
        $asisten->update([
            'nama' => $validatedData['nama'],
            'nim' => $validatedData['nim'],
            'prodi' => $validatedData['prodi'],
            'fakultas' => $validatedData['fakultas'],
            'telepon' => $validatedData['telepon'],
            'aktif' => $request->has('aktif') ? (bool)$request->aktif : true,
        ]);
        return redirect()->route('data_asistens.index')->with('success', 'Data Asisten berhasil diperbarui!');
    }
    public function destroy($id)
    {
        $dataAsisten = DataAsisten::find($id);
        $dataAsisten->delete();
        return redirect()->route('data_asistens.index')->with('success', 'Data Asisten berhasil dihapus!');
    }
    public function editProfil()
    {
        $asisten = DataAsisten::where('user_id', Auth::id())->with('user')->first();
        return view('data_asisten.edit_profil', compact('asisten'));
    }
    public function profilUpdate(Request $request)
    {
        $asisten = DataAsisten::where('user_id', Auth::id())->first();
        $user = User::findOrFail($asisten->user_id);
        $validatedData = $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'fakultas' => 'required',
            'telepon' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ], [
            'nama.required' => 'Nama harus diisi',
            'nim.required' => 'nim harus diisi',
            'prodi.required' => 'Prodi harus diisi',
            'fakultas.required' => 'Fakultas harus diisi',
            'telepon.required' => 'Telepon harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'password.min' => 'Password minimal 6 karakter',
        ]);
        $user->update([
            'name' => $validatedData['nama'],
            'email' => $validatedData['email'],
            'password' => $request->password ? Hash::make($validatedData['password']) : $user->password,
        ]);
        $asisten->update([
            'nim' => $validatedData['nim'],
            'prodi' => $validatedData['prodi'],
            'fakultas' => $validatedData['fakultas'],
            'telepon' => $validatedData['telepon'],
        ]);
        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui!');
    }
    // Reset password asisten ke default (misal: nim asisten)
    public function resetPassword($id)
    {
        $asisten = DataAsisten::findOrFail($id);
        $user = $asisten->user;
        $user->password = Hash::make($asisten->nim); // Reset ke NIM
        $user->save();
        return redirect()->back()->with('success', 'Password asisten berhasil direset ke NIM.');
    }
    // Toggle status aktif/tidak aktif asisten
    public function toggleAktif($id)
    {
        $asisten = DataAsisten::findOrFail($id);
        $asisten->aktif = !$asisten->aktif;
        $asisten->save();
        return redirect()->back()->with('success', 'Status asisten berhasil diubah.');
    }
}
