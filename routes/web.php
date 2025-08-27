<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Report\KursuReportController;
use App\Http\Controllers\Report\PolisiaReportController;
use App\Http\Controllers\HomeController;


// Route::get('/', function () {
//     return redirect(route('filament.admin.auth.login'));
// });


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/baranda', function () {
    return view('public.home');
})->name('baranda');

Route::get('/perfil', function () {
    return view('public.about');
})->name('perfil');

Route::get('/informasaun', [NewsController::class, 'index'])->name('informasaun');

Route::get('/kontaktu', function () {
    return view('public.contact');
})->name('kontaktu');

Route::get('/kursu-report/export-pdf', [KursuReportController::class, 'exportPdf'])->name('kursu_report.export_pdf');
Route::get('/polisia-report/export-pdf', [PolisiaReportController::class, 'exportPdf'])->name('polisia_report.export_pdf');

