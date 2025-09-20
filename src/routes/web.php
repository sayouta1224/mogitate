<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/products', [ProductController::class, 'handleDropdown'])->name('products');
Route::get('/register', [ProductController::class, 'register']);
Route::post('/products/register', [ProductController::class, 'store']);
Route::get('/products/{productId}', [ProductController::class, 'detail'])->name('detail');
Route::post('/products/{productId}/update', [ProductController::class, 'update']);
Route::post('/products/{productId}/delete', [ProductController::class, 'destroy']);
Route::post('/products/search', [ProductController::class, 'search']);
Route::get('/products/asclist', [ProductController::class, 'asclist']);
Route::get('/products/desclist', [ProductController::class, 'desclist']);
