<?php

use App\Http\Livewire\BleDashboard;
use App\Http\Livewire\CameraTest;
use Illuminate\Support\Facades\Route;

Route::get('/', BleDashboard::class)->name('ble.dashboard');
Route::get('/camera-test', CameraTest::class)->name('camera.test');
