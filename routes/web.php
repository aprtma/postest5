<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/about', function () {
    return "Halaman about";
}); 

Route::get('/contact', function () {
    return "Halaman contact";
});

Route::get('/user/{id}', function ($id) {
    return "User ID :". $id;
});

Route::get('/simpan', function () {
    return "Data berhasil disimpan";
});

Route::get('/produk/{nama}', function ($nama) {
    return "Nama Produk:" . $nama ;
});
