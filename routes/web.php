<?php

use App\Http\Controllers\PakanController;
use App\Http\Controllers\FrozenController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
});

// Route::get('/pakan-ikan', function () {
//     return view('pakan');
// });

// Route::get('/frozen-food', function () {
//     return view('frozen');
// });

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/pakan', [PakanController::class, 'index'])->name('pakan.index');
Route::get('/frozen', [FrozenController::class, 'index'])->name('frozen.index');


Route::prefix('admin')->group(function () {
    Route::resource('pakan', PakanController::class);
    Route::resource('frozen', FrozenController::class);
});

Route::get('/order', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');