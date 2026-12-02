<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;

Route::get('/', function () {
    return redirect()->route('jurusan.index');
});

Route::resource('jurusan', JurusanController::class);