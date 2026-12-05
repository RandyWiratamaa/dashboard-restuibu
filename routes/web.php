<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QueueTicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/display-antrean', 'display-antrean')->name('display-antrean');

Route::get('/antrianpoli', [QueueTicketController::class, 'index'])->name('antrianpoli');
Route::post('/antrianpoli/registrasi', [QueueTicketController::class, 'register'])
    ->name('antrianpoli.register');
Route::post('/antrianpoli/cek-no-rm', [QueueTicketController::class, 'checkMedicalRecordNumber'])
    ->middleware('throttle:10,1')
    ->name('antrianpoli.check-medical-record');
Route::post('/antrianpoli/{code}/ambil', [QueueTicketController::class, 'issue'])
    ->name('antrianpoli.issue');

Route::get('/jadwaloperasi', [DashboardController::class, 'jadwal_operasi'])->name('jadwaloperasi');
