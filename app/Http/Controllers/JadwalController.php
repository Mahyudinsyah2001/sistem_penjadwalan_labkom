<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataJadwal;
use App\Models\DataLaboratorium;
use App\Models\DataAsisten;
use App\Models\TahunAkademik;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalController extends Controller
{
    // Fungsi cost sederhana: jumlah bentrok jadwal (hari, jam, laboratorium sama)
    private function scheduleCost($jadwals)
    {
        if (empty($jadwals) || !(is_array($jadwals) || $jadwals instanceof \Countable)) {
            return 0;
        }
        $conflict = 0;
        for ($i = 0; $i < count($jadwals); $i++) {
            for ($j = $i + 1; $j < count($jadwals); $j++) {
                if (
                    $jadwals[$i]['hari'] == $jadwals[$j]['hari'] &&
                    $jadwals[$i]['jam'] == $jadwals[$j]['jam'] &&
                    $jadwals[$i]['laboratorium_id'] == $jadwals[$j]['laboratorium_id']
                ) {
                    $conflict++;
                }

                if (
                    $jadwals[$i]['hari'] == $jadwals[$j]['hari'] &&
                    $jadwals[$i]['jam'] == $jadwals[$j]['jam'] &&
                    $jadwals[$i]['asisten_id'] == $jadwals[$j]['asisten_id'] &&
                    $jadwals[$i]['laboratorium_id'] != $jadwals[$j]['laboratorium_id']
                ) {
                    $conflict++;
                }
            }
        }
        return $conflict;
    }

    // Fungsi untuk menghasilkan tetangga acak dari solusi saat ini
    private function randomNeighbor($jadwals)
    {
        $newJadwals = $jadwals;

        // Ambil indeks acak
        $index = array_rand($newJadwals);

        // Buat perubahan kecil (acak hari atau jam)
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $times = ['08:00-10:30', '10:30-12:00', '13:00-15:00', '15:10-16:30'];

        if (rand(0, 1)) {
            $newJadwals[$index]['hari'] = $days[array_rand($days)];
        } else {
            $newJadwals[$index]['jam'] = $times[array_rand($times)];
        }

        return $newJadwals;
    }

    public function index()
    {
        $user = auth()->user();
        $tahun_akademik = TahunAkademik::all();
        $prodi = DataAsisten::select('prodi')->distinct()->pluck('prodi');
        $tukarAsistenPending = null;
        $asistens = DataAsisten::where('aktif', true)->get();
        if (class_exists('App\\Models\\TukarAsisten')) {
            $tukarAsistenPending = \App\Models\TukarAsisten::where('status', 'pending')->get();
        }
        // Filter jadwal sesuai role
        if ($user && $user->roles == 'asisten' && $user->asisten) {
            $jadwals = DataJadwal::where('asisten_id', $user->asisten->id)->get();
        } else {
            $jadwals = DataJadwal::all();
        }
        $jadwal = $jadwals;
        return view('jadwal.index', compact('jadwals', 'tahun_akademik', 'prodi', 'tukarAsistenPending', 'jadwal', 'asistens'));
    }

    public function create()
    {
        $laboratoriums = DataLaboratorium::all();
        $asistens = DataAsisten::all();
        $tahun_akademiks = TahunAkademik::all();
        $semua_jadwal = \App\Models\DataJadwal::with(['laboratorium','asisten'])->orderBy('hari')->orderBy('jam')->get();
        return view('jadwal.create', compact('laboratoriums', 'asistens', 'tahun_akademiks', 'semua_jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'laboratorium_id' => 'required|exists:data_laboratorium,id',
            'asisten_id' => 'required|exists:data_asisten,id',
            'tahun_akademik_id' => 'required|exists:tahun_akademik,id',
            'hari' => 'required',
            'jam' => 'required',
            'prodi' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'fakultas' => 'required',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'exists' => 'Data :attribute tidak ditemukan.',
            'date' => 'Kolom :attribute harus berupa tanggal yang valid.',
        ]);

        // Validasi: asisten tidak boleh di dua laboratorium berbeda pada hari & jam yang sama
        $bentrokLab = \App\Models\DataJadwal::where('hari', $request->hari)
            ->where('jam', $request->jam)
            ->where('asisten_id', $request->asisten_id)
            ->where('laboratorium_id', '!=', $request->laboratorium_id)
            ->exists();
        if ($bentrokLab) {
            // Notifikasi flash untuk bentrok jadwal
            return redirect()->back()->withInput()->with('error', 'Asisten tidak boleh berada pada dua laboratorium berbeda di hari dan jam yang sama!');
        }

        // Cek apakah asisten sudah ada di jadwal dengan hari, jam, dan laboratorium yang sama
        $exists = DataJadwal::where('asisten_id', $request->asisten_id)
            ->where('hari', $request->hari)
            ->where('jam', $request->jam)
            ->where('laboratorium_id', $request->laboratorium_id)
            ->exists();
        if ($exists) {
            // Notifikasi flash untuk bentrok jadwal
            return redirect()->back()->withInput()->with('error', 'Asisten sudah terjadwal pada hari, jam, dan laboratorium yang sama!');
        }

        // Cek apakah sudah ada asisten lain pada jadwal (hari, jam, laboratorium) yang sama
        $asistenLain = DataJadwal::where('hari', $request->hari)
            ->where('jam', $request->jam)
            ->where('laboratorium_id', $request->laboratorium_id)
            ->where('asisten_id', '!=', $request->asisten_id)
            ->exists();
        if ($asistenLain) {
            return redirect()->back()->withInput()->with('error', 'Sudah ada asisten lain pada jadwal (hari, jam, laboratorium) yang sama!');
        }

        $jadwal = DataJadwal::create([
            'laboratorium_id' => $request->laboratorium_id,
            'asisten_id' => $request->asisten_id,
            'fakultas' => $request->fakultas,
            'tahun_akademik_id' => $request->tahun_akademik_id,
            'hari' => $request->hari,
            'jam' => $request->jam,
            'prodi' => $request->prodi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'penggunaan' => $request->penggunaan,
        ]);

        // Kirim notifikasi ke asisten yang dipilih
        if ($jadwal->asisten && $jadwal->asisten->user) {
            $jadwal->asisten->user->notify(new \App\Notifications\JadwalBaruDibuat($jadwal));
        }
        // Kirim notifikasi ke semua admin/super admin
        $admins = \App\Models\User::whereIn('roles', ['admin', 'super admin'])->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\JadwalBaruDibuat($jadwal));
        }

        return redirect()->route('data_jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data_jadwal = DataJadwal::findOrFail($id);
        $laboratoriums = DataLaboratorium::all();
        $asistens = DataAsisten::all();
        $tahun_akademiks = TahunAkademik::all();
        return view('jadwal.edit', compact('data_jadwal', 'laboratoriums', 'asistens', 'tahun_akademiks'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'laboratorium_id' => 'required|exists:data_laboratorium,id',
            'asisten_id' => 'required|exists:data_asisten,id',
            'tahun_akademik_id' => 'required|exists:tahun_akademik,id',
            'hari' => 'required',
            'jam' => 'required',
            'prodi' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'fakultas' => 'required',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'exists' => 'Data :attribute tidak ditemukan.',
            'date' => 'Kolom :attribute harus berupa tanggal yang valid.',
        ]);

        // Validasi: asisten tidak boleh di dua laboratorium berbeda pada hari & jam yang sama (kecuali data yang sedang diedit)
        $bentrokLab = \App\Models\DataJadwal::where('hari', $request->hari)
            ->where('jam', $request->jam)
            ->where('asisten_id', $request->asisten_id)
            ->where('laboratorium_id', '!=', $request->laboratorium_id)
            ->where('id', '!=', $id)
            ->exists();
        if ($bentrokLab) {
            // Notifikasi flash untuk bentrok jadwal
            return redirect()->back()->withInput()->with('error', 'Asisten tidak boleh berada pada dua laboratorium berbeda di hari dan jam yang sama!');
        }

        // Cek apakah asisten sudah ada di jadwal dengan hari, jam, dan laboratorium yang sama (kecuali data yang sedang diedit)
        $exists = DataJadwal::where('asisten_id', $request->asisten_id)
            ->where('hari', $request->hari)
            ->where('jam', $request->jam)
            ->where('laboratorium_id', $request->laboratorium_id)
            ->where('id', '!=', $id)
            ->exists();
        if ($exists) {
            // Notifikasi flash untuk bentrok jadwal
            return redirect()->back()->withInput()->with('error', 'Asisten sudah terjadwal pada hari, jam, dan laboratorium yang sama!');
        }

        // Cek apakah sudah ada asisten lain pada jadwal (hari, jam, laboratorium) yang sama (kecuali data yang sedang diedit)
        $asistenLain = DataJadwal::where('hari', $request->hari)
            ->where('jam', $request->jam)
            ->where('laboratorium_id', $request->laboratorium_id)
            ->where('asisten_id', '!=', $request->asisten_id)
            ->where('id', '!=', $id)
            ->exists();
        if ($asistenLain) {
            return redirect()->back()->withInput()->with('error', 'Sudah ada asisten lain pada jadwal (hari, jam, laboratorium) yang sama!');
        }

        $jadwal = DataJadwal::findOrFail($id);
        $jadwal->update([
            'laboratorium_id' => $request->laboratorium_id,
            'asisten_id' => $request->asisten_id,
            'fakultas' => $request->fakultas,
            'tahun_akademik_id' => $request->tahun_akademik_id,
            'hari' => $request->hari,
            'jam' => $request->jam,
            'prodi' => $request->prodi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'penggunaan' => $request->penggunaan,
        ]);

        return redirect()->route('data_jadwal.index')->with('success', 'Jadwal berhasil diupdate!');
    }

    public function destroy($id)
    {
        $jadwal = DataJadwal::findOrFail($id);
        $jadwal->delete();
        return redirect()->route('data_jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    public function cetakPDF()
    {
        $jadwals = DataJadwal::all();
        $pdf = Pdf::loadView('jadwal.pdf', compact('jadwals'));
        return $pdf->download('jadwal-laboratorium.pdf');
    }
}
