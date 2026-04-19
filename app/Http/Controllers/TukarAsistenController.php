<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TukarAsisten;
use App\Models\DataJadwal;
use App\Models\DataAsisten;
use Illuminate\Support\Facades\Auth;

class TukarAsistenController extends Controller
{
    // Form pengajuan pertukaran asisten
    public function create($jadwal_id)
    {
        $jadwal = DataJadwal::findOrFail($jadwal_id);
        $asistens = DataAsisten::where('id', '!=', $jadwal->asisten_id)->get();
        return view('tukar_asisten.create', compact('jadwal', 'asistens'));
    }

    // Proses pengajuan pertukaran
    public function store(Request $request, $jadwal_id)
    {
        $request->validate([
            'asisten_pengganti_id' => 'required|exists:data_asisten,id',
        ]);
        $jadwal = DataJadwal::findOrFail($jadwal_id);
        TukarAsisten::create([
            'jadwal_id' => $jadwal_id,
            'asisten_lama_id' => $jadwal->asisten_id,
            'asisten_pengganti_id' => $request->asisten_pengganti_id,
            'status' => 'pending',
        ]);
        return redirect()->route('data_jadwal.index')->with('success', 'Permintaan pertukaran asisten berhasil diajukan.');
    }
}
