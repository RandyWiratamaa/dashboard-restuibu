<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisplayController;
use App\Http\Controllers\QueueCallController;
use App\Http\Controllers\QueueTicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/display-antrean', [DisplayController::class, 'index'])->name('display-antrean');
Route::get('/display-antrean/status', [DisplayController::class, 'status'])
    ->name('display-antrean.status');
Route::get('/display-antrean/speech/{code}/{eventId}', [DisplayController::class, 'speech'])
    ->where('code', 'P|A')
    ->name('display-antrean.speech');

Route::get('/antrianpoli', [QueueTicketController::class, 'index'])->name('antrianpoli');
Route::post('/antrianpoli/registrasi', [QueueTicketController::class, 'register'])
    ->name('antrianpoli.register');
Route::post('/antrianpoli/cek-no-rm', [QueueTicketController::class, 'checkMedicalRecordNumber'])
    ->middleware('throttle:10,1')
    ->name('antrianpoli.check-medical-record');
Route::post('/antrianpoli/{code}/ambil', [QueueTicketController::class, 'issue'])
    ->name('antrianpoli.issue');

Route::get('/pemanggil/poliklinik', [QueueCallController::class, 'polyclinic'])
    ->name('pemanggil.poliklinik');
Route::get('/pemanggil/administrasi', [QueueCallController::class, 'administration'])
    ->name('pemanggil.administrasi');
Route::get('/pemanggil/{code}/status', [QueueCallController::class, 'status'])
    ->whereIn('code', ['P', 'A'])
    ->name('pemanggil.status');
Route::post('/pemanggil/{code}/publish', [QueueCallController::class, 'publish'])
    ->whereIn('code', ['P', 'A'])
    ->name('pemanggil.publish');
Route::get('/jadwaloperasi', [DashboardController::class, 'jadwal_operasi'])->name('jadwaloperasi');
