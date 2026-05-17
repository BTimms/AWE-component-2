<?php

use App\Http\Controllers\ProfileController;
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

//Route::get('/', function () {
   // return view('welcome');
//});

Route::get('/', function () {
    return view('home');
})->name('home');



Route::get('/products', [\App\Http\Controllers\ProductController::class,'index'])->name('product');
Route::get('/product/create', [\App\Http\Controllers\ProductController::class,'create'])->name('create');
Route::get('/products/{id}', [\App\Http\Controllers\ProductController::class, 'show'])->name('product-show');
Route::get('/product/create', [\App\Http\Controllers\ProductController::class, 'create'])->middleware('auth','checkrole:admin')->name('create');
Route::post('/product', [\App\Http\Controllers\ProductController::class,'store'])->name('store');
Route::get('/product/{product}/edit', [\App\Http\Controllers\ProductController::class, 'edit'])->name('product-edit');
//Route::put('/product/{id}/edit', [\App\Http\Controllers\ProductController::class, 'update'])->name('product-update');
Route::put('/products/{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('product-update');
Route::delete('/products/{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('destroy');









Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('destroy');
});

require __DIR__.'/auth.php';
