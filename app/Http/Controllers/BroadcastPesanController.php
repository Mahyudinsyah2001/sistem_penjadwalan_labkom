<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\BroadcastPesanNotification;

class BroadcastPesanController extends Controller
{
    // Tampilkan form broadcast pesan
    public function form()
    {
        return view('broadcast_pesan');
    }

    // Proses kirim broadcast pesan ke semua user
    public function kirim(Request $request)
    {
        $request->validate([
            'pesan' => 'required|string|max:255',
        ]);

        $pesan = $request->input('pesan');
        $users = User::all();
        foreach ($users as $user) {
            $user->notify(new BroadcastPesanNotification($pesan));
        }

        return redirect()->route('broadcast.pesan.form')->with('success', 'Pesan broadcast berhasil dikirim ke semua user!');
    }
}
