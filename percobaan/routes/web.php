<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NamaController;

Route::get('/', [NamaController::class, 'tampilkanNama']);