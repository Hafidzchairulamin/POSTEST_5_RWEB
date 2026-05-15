<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Halaman Utama';
});

Route::get('/about', function () {
    return 'Halaman About';
});

Route::get('/user/{nama}', function ($nama) {
    return 'Nama User: ' . $nama;
});

Route::get('/produk/{id}', function ($id) {
    return 'ID Produk: ' . $id;
});

Route::get('/kategori/{jenis}', function ($jenis) {
    return 'Kategori: ' . $jenis;
});