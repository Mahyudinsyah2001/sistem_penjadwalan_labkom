<?php

namespace App\Http\Controllers;
use App\Models\DataAsisten;
use App\Models\DataLaboratorium;
use App\Models\DataJadwal;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
{
    $jadwalCount = DataJadwal::count();
    $jadwal = DataJadwal::all();
    $user = auth()->user();

    $laboratorium = DataLaboratorium::count();
    $asistenCount = DataAsisten::count();
    $asisten = $user->asisten;

    $jadwalAsisten = collect(); // Default kosong

    if ($user->roles == 'asisten' && $asisten) {
        $jadwalAsisten = DataJadwal::where('asisten_id', $asisten->id)->get();
    }

    return view('home', compact('asistenCount', 'laboratorium', 'jadwal', 'jadwalCount', 'jadwalAsisten'));
}

}
