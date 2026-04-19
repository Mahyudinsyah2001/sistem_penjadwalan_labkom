<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AsistenController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\LandingpageController;
use App\Http\Controllers\TahunAkademikController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BroadcastPesanController;
use App\Http\Controllers\TukarAsistenController;
use App\Http\Controllers\PersetujuanTukarAsistenController;
use App\Http\Controllers\TukarJadwalAsistenController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Route::get('/', [App\Http\Controllers\LandingpageController::class, 'index']);

Route::get('/login', function () {
    return view('layouts.app');
});


Route::get('/', function() {
    return view('landingpage');
})->name('welcome.index');

Auth::routes();


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/asisten', [AsistenController::class, 'index'])->name('data_asistens.index');
Route::get('/profil', [AsistenController::class, 'profil'])->name('profil.index');
Route::put('/profilUpdate', [AsistenController::class, 'profilUpdate'])->name('profil.profilUpdate');
Route::delete('/profil/destroy/{id}', [AsistenController::class, 'destroy'])->name('asistens_profil.destroy');
Route::get('/data_asistens/create', [AsistenController::class, 'create'])->name('data_asistens.create');
Route::post('/data_asistens', [AsistenController::class, 'store'])->name('data_asistens.store');
Route::get('/data_asistens/edit/{id}', [AsistenController::class, 'edit'])->name('data_asistens.edit');
Route::put('/data_asistens/update/{id}', [AsistenController::class, 'update'])->name('data_asistens.update');
Route::delete('/data_asistens/destroy/{id}', [AsistenController::class, 'destroy'])->name('data_asistens.destroy');
Route::post('/data_asistens/toggle-aktif/{id}', [AsistenController::class, 'toggleAktif'])->name('data_asistens.toggleAktif');

Route::get('/laboratorium', [LaboratoriumController::class, 'index'])->name('data_laboratorium.index');
Route::get('/data_laboratorium/create', [LaboratoriumController::class, 'create'])->name('data_laboratorium.create');
Route::post('/data_laboratorium', [LaboratoriumController::class, 'store'])->name('data_laboratorium.store');
Route::get('/data_laboratorium/edit/{id}', [LaboratoriumController::class, 'edit'])->name('data_laboratorium.edit');
Route::put('/data_laboratorium/update/{id}', [LaboratoriumController::class, 'update'])->name('data_laboratorium.update');
Route::delete('/data_laboratorium/destroy/{id}', [LaboratoriumController::class, 'destroy'])->name('data_laboratorium.destroy');

Route::resource('tahun_akademik', TahunAkademikController::class);


Route::get('/jadwal', [JadwalController::class, 'index'])->name('data_jadwal.index');
Route::get('/data_jadwal/create', [JadwalController::class, 'create'])->name('data_jadwal.create');
Route::post('/data_jadwal', [JadwalController::class, 'store'])->name('data_jadwal.store');
Route::get('/data_jadwal/edit/{id}', [JadwalController::class, 'edit'])->name('data_jadwal.edit');
Route::put('/data_jadwal/update/{id}', [JadwalController::class, 'update'])->name('data_jadwal.update');
Route::delete('/data_jadwal/destroy/{id}', [JadwalController::class, 'destroy'])->name('data_jadwal.destroy');

Route::get('/user', [UserController::class, 'index'])->name('data_user.index');
Route::get('/data_user/create', [UserController::class, 'create'])->name('data_user.create');
Route::post('/data_user', [UserController::class, 'store'])->name('data_user.store');
Route::get('/data_user/edit/{id}', [UserController::class, 'edit'])->name('data_user.edit');
Route::put('/data_user/update/{id}', [UserController::class, 'update'])->name('data_user.update');
Route::delete('/data_user/destroy/{id}', [UserController::class, 'destroy'])->name('data_user.destroy');

Route::get('/jadwal/cetak-pdf', [JadwalController::class, 'cetakPDF'])->name('hasil.pdf');
Route::get('/jadwal/optimasi', [App\Http\Controllers\JadwalController::class, 'simulatedAnnealingSchedule'])->name('jadwal.optimasi');


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// Notifikasi: tandai sudah dibaca
Route::post('/notifikasi/mark-read/{id}', function($id) {
    $notif = Auth::user()->notifications()->findOrFail($id);
    $notif->markAsRead();
    return back();
})->name('markNotifRead')->middleware('auth');

// Route reset password untuk asisten
Route::get('/asisten/reset-password/{id}', [AsistenController::class, 'resetPassword'])->name('asisten.reset_password');

// Route::post('/data_hasil', [HasilController::class, 'store'])->name('data_hasil.store');
// Route::post('/data_hasil/edit/{id}', [HasilController::class, 'edit'])->name('data_hasil.edit');
// Route::put('/data_hasil/update/{id}', [HasilController::class, 'update'])->name('data_hasil.update');
// Route::delete('/data_hasil/destroy/{id}', [HasilController::class, 'destroy'])->name('data_hasil.destroy');

Route::get('/kalender', function() {
    return view('kalender.index');
})->name('kalender.index');

Route::get('/kalender-aktif', function() {
    return view('kalender.aktif');
})->name('kalender.aktif');
