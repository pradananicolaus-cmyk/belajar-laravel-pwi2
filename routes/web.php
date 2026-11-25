<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Sendy Prayogo',
        'kelas' => 'TSM-00',
        'nim'   => '0123456789',
    ]);
});

Route::view('/contact', 'pages.contact');

// menampilkan data produk dari database
Route::get('/product', [ProductController::class, 'index']);

// menampilkan halaman form insert data (wajib di atas /product/{id})
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

// menyimpan data dari form ke database (dengan validasi)
Route::post('/product', [ProductController::class, 'store']);

// menampilkan detail produk berdasarkan id
Route::get('/product/{id}', [ProductController::class, 'show']);

// menampilkan form edit data
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// menyimpan perubahan data dari form edit
Route::put('/product/{id}', [ProductController::class, 'update']);

// menghapus data produk berdasarkan id
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// resource controller untuk kategori produk
Route::resource('/category', CategoryController::class);