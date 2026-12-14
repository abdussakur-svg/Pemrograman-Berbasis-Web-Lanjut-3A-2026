
<?php

use App\Models\Kategori;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BukuController;
use App\Http\Controllers\Api\RekapController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/rekap/buku-per-kategori', [
    RekapController::class,
    'bukuPerKategori'
]);

Route::get('/rekap/peminjaman-per-buku', [
    RekapController::class,
    'peminjamanPerBuku'
]);

Route::get('/rekap/pemminjaman-per-buku', [
    RekapController::class,
    'peminjamanPerBuku'
]);

Route::get('/kategori', function () {
    return response()->json(
        Kategori::select('id', 'nama')->get()
    );
});


Route::apiResource('buku', BukuController::class);
