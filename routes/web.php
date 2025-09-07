<?php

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

use App\Http\Controllers\AbsenController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// use Illuminate\Routing\Route;
// use Illuminate\Support\Facades\Auth;

Auth::routes();

// Route Login
Route::get('/', 'HomeController@index');

// Route Page scan absen
Route::get('absen-guru', 'ScanController@bukaabsenmasuk');
Route::get('absen-pulang', 'ScanController@bukaabsenpulang');
Route::post('scan-masuk', 'ScanController@absenmasuk');
Route::post('scan-pulang', 'ScanController@absenpulang');
Route::get('caridata/{kode}', 'ScanController@cari');


// Menu Admin
Route::get('home', 'HomeController@index');

// Menu Guru
Route::resource('guru', 'GuruController');
Route::get('cetaksemua', 'GuruController@semuakartu');
Route::get('hapusguru/{id}', 'GuruController@hapus');

// Menu Riwayat
Route::resource('riwayat', 'RiwayatController');
Route::get('laporan', 'RiwayatController@bukacetaklaporan');
Route::get('cetak/{tglawal}/{tglakhir}/{nama_id}', 'RiwayatController@carilaporan');
Route::post('search-riwayat', 'RiwayatController@search');
Route::get('laporanperbulan', 'RiwayatController@bukaperbulan');
Route::get('cetakperbulan/{tglawal}/{tglakhir}', 'RiwayatController@cariperbulan');

// Menu Absensi
Route::resource('absensi', 'AbsenController');

// Menu Izin
Route::get('izin', 'IzinController@index');
Route::get('izinadd', 'IzinController@add');
Route::post('izinsimpan', 'IzinController@simpan');
Route::get('izinlaporan', 'IzinController@bukacetaklaporan');
// Route::get('izinsurat', 'IzinController@cetaksurat');
Route::get('izincetak/{tglawal}/{tglakhir}', 'IzinController@carilaporan');
Route::post('search-izin', 'IzinController@search');

// Menu Rekap
// Route::get('rekap', 'RekapController@index');
// Route::get('lihatrekap/{id}', 'RekapController@lihatrekap');
// Route::post('search-rekap', 'RekapController@searchRekap');
