<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\AdminController;

Route::prefix('admin')->group(function () {
    Route::get('/',        [AdminController::class, 'home'])->name('admin.home');
    Route::get('/photos',  [AdminController::class, 'photos'])->name('admin.photos');
    Route::get('/contact', [AdminController::class, 'contact'])->name('admin.contact');
});

Route::redirect('/', '/admin');
