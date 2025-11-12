<?php

use Illuminate\Support\Facades\Route;

Route::get('/beranda', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    $biodata = [
        'nama' => 'Agung permana',
        'umur' => 21,
        'alamat' => 'Bandung',
    ];
    return view('pages.about' ,$biodata);
});

Route::get('/contact', function () {
    return view('pages.contact');
});