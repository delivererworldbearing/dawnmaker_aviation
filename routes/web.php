<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataPilotController;
use App\Models\DataPilot;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $totalPilot = DataPilot::count();
        $pilotAktif = DataPilot::where('status', true)->count();
        $totalJamTerbang = DataPilot::sum('jam_terbang');
        $pilotSaya = DataPilot::where('user_id', $user->id)->first();

        return view('dashboard', compact('totalPilot', 'pilotAktif', 'totalJamTerbang', 'pilotSaya'));
    })->name('dashboard');

    // CRUD Data Pilot (khusus Admin)
    Route::resource('pilot', DataPilotController::class)->except(['show']);

    // Profil Pilot (khusus Pilot mengedit datanya sendiri)
    Route::get('/profil-saya', [DataPilotController::class, 'editProfil'])->name('profil.edit');
    Route::put('/profil-saya', [DataPilotController::class, 'updateProfil'])->name('profil.update');
});
