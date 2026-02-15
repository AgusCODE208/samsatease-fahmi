<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BpkbController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\FakturController;
use App\Http\Controllers\Admin\PerdealerController;
use App\Http\Controllers\Admin\RekapController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Master\DashboardController;
use App\Http\Controllers\Master\DealerController;
use App\Http\Controllers\Master\MerkController;
use App\Http\Controllers\Master\TypeController;
use App\Http\Controllers\Master\WilayahController;

use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/postlogin', [LoginController::class, 'postlogin'])->name('postlogin');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/setting/profile', [LoginController::class, 'profileSettings'])->name('profile.settings');
    Route::put('/setting/profile/update', [LoginController::class, 'updateProfile'])->name('profile.update');
});

Route::middleware(['auth', 'role:master'])->group(function () {
    Route::get('/master/dashboard', [DashboardController::class, 'Dashboard'])->name('master.dashboard');

    Route::get('/master/dealer', [DealerController::class, 'Dealer'])->name('master.dealers.index');
    Route::post('/master/tambahDealer', [DealerController::class, 'TambahDealer'])->name('master.dealers.store');
    Route::put('/master/editDealer/{id}', [DealerController::class, 'EditDealer'])->name('master.dealers.update');
    Route::delete('/master/hapusDealer/{id}', [DealerController::class, 'HapusDealer'])->name('master.dealers.delete');

    Route::get('/master/merk', [MerkController::class, 'Merk'])->name('master.merks.index');
    Route::post('/master/tambahMerk', [MerkController::class, 'TambahMerk'])->name('master.merks.store');
    Route::put('/master/editMerk/{id)', [MerkController::class, 'EditMerk'])->name('master.merks.update');
    Route::delete('/master/hapusMerk/{id}', [MerkController::class, 'HapusMerk'])->name('master.merks.destroy');

    Route::get('/master/type', [TypeController::class, 'Type'])->name('master.types.index');
    Route::post('/master/tambahType', [TypeController::class, 'TambahType'])->name('master.types.store');
    Route::put('/master/editType/{id}', [TypeController::class, 'EditType'])->name('master.types.update');
    Route::delete('/master/hapusType/{id}', [TypeController::class, 'HapusType'])->name('master.types.delete');

    Route::get('/master/wilayah', [WilayahController::class, 'Wilayah'])->name('master.wilayahs.index');
    Route::post('/master/tambahkategori', [WilayahController::class, 'TambahKategori'])->name('master.wilayahs.kategori.store');
    Route::put('/master/editkategori/{id}', [WilayahController::class, ' EditKategori'])->name('master.wilayahs.kategori.update');
    Route::delete('/master/hapuskategori/{id}', [WilayahController::class, 'HapusKategori'])->name('master.wilayahs.kategori.delete');

    Route::post('/master/tambahWilayah', [WilayahController::class, 'TambahWilayah'])->name('master.wilayahs.store');
    Route::put('/master/editWilayah/{id}', [WilayahController::class, 'EditWilayah'])->name('master.wilayahs.update');
    Route::delete('/master/hapusWilayah/{id}', [WilayahController::class, 'HapusWilayah'])->name('master.wilayah.delete');

    Route::post('/master/tambahWilayahBeranak', [WilayahController::class, 'TambahWilayahBeranak'])->name('master.wilayahs.beranak.store');
    Route::put('/master/editWilayahBeranak/{id}', [WilayahController::class, 'EditWilayahBeranak'])->name('master.wilayahs.beranak.update');
    Route::delete('/master/hapusWilayahBeranak/{id}', [WilayahController::class, 'HapusWilayahBeranak'])->name('master.wilayahs.beranak.delete');

    Route::post('/master/tambahWilayahBiayaKategori', [WilayahController::class, 'TambahWilayahBiayaKategori'])->name('master.wilayahs.biaya.kategori.store');
    Route::put('/master/editWilayahBiayaKategori/{id}', [WilayahController::class, 'EditWilayahBiayaKategori'])->name('master.wilayahs.biaya.kategori.update');
    Route::delete('/master/hapusWilayahBiayaKategori/{id}', [WilayahController::class, 'HapusWilayahBiayaKategori'])->name('master.wilayahs.biaya.kategori.delete');

    Route::post('/master/tambahWilayahBiayaDealer', [WilayahController::class, 'TambahWilayahBiayaDealer'])->name('master.wilayahs.biaya.dealer.store');
    Route::put('/master/editWilayahBiayaDealer/{id}', [WilayahController::class, 'EditWilayahBiayaDealer'])->name('master.wilayahs.biaya.dealer.update');
    Route::delete('/master/hapusWilayahBiayaDealer/{id}', [WilayahController::class, 'HapusWilayahBiayaDealer'])->name('master.wilayahs.biaya.dealer.delete');


    Route::get('/master/akun', [DashboardController::class, 'Akun'])->name('master.users.index');
    Route::post('/master/tambahAkun', [DashboardController::class, 'TambahAkun'])->name('master.users.store');
    Route::put('/master/editAkun/{id}', [DashboardController::class, 'EditAkun'])->name('master.users.update');
    Route::delete('/master/hapusAkun/{id}', [DashboardController::class, 'HapusAkun'])->name('master.users.delete');

    Route::get('/master/biaya', [DashboardController::class, 'biaya'])->name('master.biaya.index');
    Route::post('/master/biaya', [DashboardController::class, 'storeBiaya'])->name('master.biaya.store');
    Route::put('/master/biaya/{id}', [DashboardController::class, 'updateBiaya'])->name('master.biaya.update');
    Route::delete('/master/biaya/{id}', [DashboardController::class, 'destroyBiaya'])->name('master.biaya.delete');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'DashboardAdmin'])->name('admin.dashboard');

    Route::get('/admin/management', [FakturController::class, 'management'])->name('admin.management.index');
    Route::get('/admin/management/get-form-data', [FakturController::class, 'getFormData'])->name('admin.management.getFormData');
    // FAKTUR
    Route::post('/admin/faktur', [FakturController::class, 'storeFaktur'])->name('admin.management.faktur.store');
    Route::put('/admin/faktur/{faktur}', [FakturController::class, 'updateFaktur'])->name('admin.management.faktur.update');
    Route::delete('/admin/faktur/{faktur}', [FakturController::class, 'destroyFaktur'])->name('admin.management.faktur.destroy');

    // PROSES (AUTO)
    Route::post('/admin/proses/{faktur}', [FakturController::class, 'storeProses'])->name('admin.management.proses.store');

    // STNK
    Route::post('/admin/stnk/{faktur}', [FakturController::class, 'storeStnk'])->name('admin.management.stnk.store');
    Route::put('/admin/stnk/{stnk}', [FakturController::class, 'updateStnk'])->name('admin.management.stnk.update');
    Route::delete('/admin/stnk/{stnk}', [FakturController::class, 'destroyStnk'])->name('admin.management.stnk.destroy');

    // BPKB
    Route::post('/admin/bpkb/{stnk}', [FakturController::class, 'storeBpkb'])->name('admin.management.bpkb.store');
    Route::put('/admin/bpkb/{bpkb}', [FakturController::class, 'updateBpkb'])->name('admin.management.bpkb.update');
    Route::delete('/admin/bpkb/{bpkb}', [FakturController::class, 'destroyBpkb'])->name('admin.management.bpkb.destroy');

    Route::get('/summary', [FakturController::class, 'getSummaryData'])->name('admin.management.summary');
    Route::get('/admin/management/get-wilayah-beranak-filter', [FakturController::class, 'getWilayahBeranakForFilter'])->name('admin.management.getWilayahBeranakFilter');

    Route::delete('/admin/management/delete-multiple',[FakturController::class, 'deleteMultipleFakturs'])->name('admin.management.delete-multiple');

    // ---------- Perdealer --------------//
    Route::get('/admin/perdealer', [PerdealerController::class, 'Perdealer'])->name('admin.transaksi.dealer');
    Route::get('/admin/perdealer/get-form-data', [PerdealerController::class, 'getFormData'])->name('admin.perdealer.getFormData');
    Route::get('/admin/perdealer/get-wilayah-beranak-filter', [PerdealerController::class, 'getWilayahBeranakForFilter'])->name('admin.perdealer.getWilayahBeranakFilter');

    // FAKTUR
    Route::post('/admin/perdealer/faktur', [PerdealerController::class, 'storeFaktur'])->name('admin.perdealer.faktur.store');
    Route::put('/admin/perdealer/faktur/{faktur}', [PerdealerController::class, 'updateFaktur'])->name('admin.perdealer.faktur.update');
    Route::delete('/admin/perdealer/faktur/{faktur}', [PerdealerController::class, 'destroyFaktur'])->name('admin.perdealer.faktur.destroy');

    // PROSES (AUTO)
    Route::post('/admin/perdealer/proses/{faktur}', [PerdealerController::class, 'storeProses'])->name('admin.perdealer.proses.store');

    // STNK
    Route::post('/admin/perdealer/stnk/{faktur}', [PerdealerController::class, 'storeStnk'])->name('admin.perdealer.stnk.store');
    Route::put('/admin/perdealer/stnk/{stnk}', [PerdealerController::class, 'updateStnk'])->name('admin.perdealer.stnk.update');
    Route::delete('/admin/perdealer/stnk/{stnk}', [PerdealerController::class, 'destroyStnk'])->name('admin.perdealer.stnk.destroy');

    // BPKB
    Route::post('/admin/perdealer/bpkb/{stnk}', [PerdealerController::class, 'storeBpkb'])->name('admin.perdealer.bpkb.store');
    Route::put('/admin/perdealer/bpkb/{bpkb}', [PerdealerController::class, 'updateBpkb'])->name('admin.perdealer.bpkb.update');
    Route::delete('/admin/perdealer/bpkb/{bpkb}', [PerdealerController::class, 'destroyBpkb'])->name('admin.perdealer.bpkb.destroy');
    Route::get('/perdealer/summary', [PerdealerController::class, 'getSummaryData'])->name('admin.perdealer.summary');
    Route::delete('/admin/perdealer/delete-multiple',[PerdealerController::class, 'deleteMultipleFakturs'])->name('admin.perdealer.delete-multiple');

    // ---------- Rekapitulasi --------------//
    Route::get('/admin/rekapKeuangan', [RekapController::class, 'index'])->name('admin.rekap.index');
    Route::post('/admin/rekapKeuangan', [RekapController::class, 'store'])->name('admin.rekap.store');
    Route::get('/admin/rekap/get-wilayah-beranak', [RekapController::class, 'getWilayahBeranak'])->name('admin.rekap.getWilayahBeranak');
    Route::get('/admin/rekap/get-stck-by-filter', [RekapController::class, 'getStckByFilter'])->name('admin.rekap.getStckByFilter');

    // ---------- Export --------------//
    Route::get('/export/rekap', [ExportController::class, 'rekap'])->name('admin.export.rekap');
    Route::get('/admin/export/rekap/get-wilayah-beranak', [ExportController::class, 'getWilayahBeranakForExport'])->name('admin.export.rekap.getWilayahBeranak');
    Route::post('/export/excel', [ExportController::class, 'exportExcel'])->name('admin.export.excel');
    Route::post('/print/rekap', [ExportController::class, 'print'])->name('admin.print.rekap');

    Route::get('/admin/tagihan', [ExportController::class, 'tagihan'])->name('admin.export.tagihan');
    Route::post('/export/tagihan/excel', [ExportController::class, 'exportTagihanExcel'])->name('admin.export.tagihan.excel');
    Route::post('/print/tagihan/rekap', [ExportController::class, 'printTagihan'])->name('admin.print.tagihan');
    Route::post('/admin/export/tagihan/reset', [ExportController::class, 'resetStatus'])->name('admin.export.tagihan.reset');

    // ---------- BPKB --------------//
    Route::get('/admin/bpkb', [BpkbController::class, 'bpkbIndex'])->name('admin.bpkb.index');
    Route::post('/bpkb/export-excel', [BpkbController::class, 'exportBpkbExcel'])->name('admin.bpkb.export.excel');
    Route::post('/bpkb/print', [BpkbController::class, 'printBpkb'])->name('admin.bpkb.print');
    Route::post('/admin/bpkb/reset-status', [BpkbController::class, 'resetBpkbStatus'])->name('admin.bpkb.reset');
});
