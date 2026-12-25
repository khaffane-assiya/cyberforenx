<?php

use App\Http\Controllers\IncidentController;
use App\Http\Controllers\ProfileController;
use App\Models\Incident;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalIncidents = Incident::count();
    $openIncidents = Incident::where('status', 'open')->count();
    $criticalIncidents = Incident::where('severity', 'critical')->count();
    $resolvedIncidents = Incident::where('status', 'resolved')->count();

    return view('dashboard', compact(
        'totalIncidents',
        'openIncidents',
        'criticalIncidents',
        'resolvedIncidents'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('incidents', IncidentController::class);
});

require __DIR__.'/auth.php';