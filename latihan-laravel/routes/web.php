<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Routing Laravel Lengkap (GET, POST, PUT, PATCH)
|--------------------------------------------------------------------------
| File ini berisi semua contoh route dasar di Laravel untuk simulasi CRUD
| tanpa database. Simpan file ini di folder: routes/web.php
|
| Pastikan kamu juga sudah membuat view:
| - resources/views/form-produk.blade.php
| - resources/views/edit-produk.blade.php
| - resources/views/edit-harga.blade.php
*/

// 🔹 1. Route GET — Menampilkan form input produk
Route::get('/form-produk', function () {
    return view('form-produk');
});

// 🔹 2. Route POST — Menerima data produk dari form
Route::post('/kirim-produk', function (Request $request) {
    $nama = $request->input('nama');
    $harga = $request->input('harga');
    $kategori = $request->input('kategori');

    return "Produk bernama <b>$nama</b> dengan harga <b>Rp$harga</b> 
    termasuk kategori <b>$kategori</b> berhasil dikirim!";
});

// 🔹 3. Route GET — Menampilkan form edit produk
Route::get('/produk/edit', function () {
    return view('edit-produk');
});

// 🔹 4. Route PUT — Menangani update seluruh data produk
Route::put('/produk/update', function (Request $request) {
    $namaBaru = $request->input('nama');
    $hargaBaru = $request->input('harga');
    $kategoriBaru = $request->input('kategori');

    return "Data produk berhasil diperbarui menjadi:<br>
    <b>Nama:</b> $namaBaru <br>
    <b>Harga:</b> Rp$hargaBaru <br>
    <b>Kategori:</b> $kategoriBaru";
});

// 🔹 5. Route GET — Menampilkan form ubah harga (PATCH)
Route::get('/produk/edit-harga', function () {
    return view('edit-harga');
});

// 🔹 6. Route PATCH — Menangani update sebagian data (harga saja)
Route::patch('/produk/update-harga', function (Request $request) {
    $hargaBaru = $request->input('harga');
    return "Harga produk berhasil diperbarui menjadi <b>Rp$hargaBaru</b> 
    (tanpa mengubah data lain).";
});