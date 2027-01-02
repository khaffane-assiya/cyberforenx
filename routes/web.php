
<?php

use App\Http\Controllers\IntelligentAnalysisController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\LogAnalysisController;
use App\Http\Controllers\ForensicReportController;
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

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Incidents
    Route::resource('incidents', IncidentController::class);

    // Evidence Management
    Route::resource('evidences', EvidenceController::class);

    Route::get(
        '/evidences/{evidence}/versions/{version}/verify',
        [EvidenceController::class, 'verifyVersion']
    )->name('evidences.versions.verify');

    // Log Analysis
    Route::get(
        '/logs/analysis',
        [LogAnalysisController::class, 'index']
    )->name('logs.analysis');

    // Intelligent Analysis
    Route::get(
        '/intelligent-analysis',
        [IntelligentAnalysisController::class, 'index']
    )->name('intelligent-analysis.index');

    // Forensic Reports
    Route::get('/forensic-reports', [ForensicReportController::class, 'index'])
        ->name('forensic-reports.index');

    Route::get('/forensic-reports/{incident}', [ForensicReportController::class, 'show'])
        ->name('forensic-reports.show');

});

require __DIR__.'/auth.php';
