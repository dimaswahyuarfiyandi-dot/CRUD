<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MahasiswaQBController;

// RAW SQL
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/create', [MahasiswaController::class, 'create']);
Route::post('/mahasiswa/store', [MahasiswaController::class, 'store']);
Route::get('/mahasiswa/edit/{id}', [MahasiswaController::class, 'edit']);
Route::post('/mahasiswa/update/{id}', [MahasiswaController::class, 'update']);
Route::get('/mahasiswa/delete/{id}', [MahasiswaController::class, 'destroy']);

// QUERY BUILDER
Route::get('/mahasiswa-qb', [MahasiswaQBController::class, 'index']);
Route::get('/mahasiswa-qb/create', [MahasiswaQBController::class, 'create']);
Route::post('/mahasiswa-qb/store', [MahasiswaQBController::class, 'store']);
Route::get('/mahasiswa-qb/edit/{id}', [MahasiswaQBController::class, 'edit']);
Route::post('/mahasiswa-qb/update/{id}', [MahasiswaQBController::class, 'update']);
Route::get('/mahasiswa-qb/delete/{id}', [MahasiswaQBController::class, 'destroy']);