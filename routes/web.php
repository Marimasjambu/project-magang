<?php

use App\Http\Controllers\Admin\SertifikatController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArsipSuratController;
use App\Http\Controllers\Admin\InventarisController;
use App\Http\Controllers\Admin\InstrukturController;
use App\Http\Controllers\Atasan\LaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DetailSiswaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AtasanController;
use App\Http\Controllers\InstrukturController as ControllersInstrukturController;
use App\Http\Controllers\Instruktur\NilaiController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\SiswaLoginController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\Atasan\TransaksiController as AtasanTransaksiController;
use App\Http\Controllers\Atasan\InventarisController as AtasanInventarisController;
use App\Http\Controllers\Atasan\KelolaAdminController;
use App\Http\Controllers\Atasan\UserManagementController;
use App\Http\Controllers\Admin\CalendarController as AdminCalendar;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\InstrukturJadwalController;
use App\Http\Controllers\Admin\FasilitasJadwalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('auth', [AuthController::class, 'auth'])->name('auth');
Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
Route::post('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
Route::get('login', [AuthController::class, 'auth'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register'])->name('register');
Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// ini untuk dashboard masing2 role
Route::get('admin', [AdminController::class, 'index'])->name('admin')->middleware('role:admin');
Route::get('siswa', [SiswaController::class, 'index'])->name('siswa')->middleware('role:siswa');
Route::get('siswa/nilai', [SiswaController::class, 'nilai'])->name('siswa.nilai')->middleware('role:siswa');
Route::get('atasan', [AtasanController::class, 'index'])->name('atasan')->middleware(['role:atasan', 'verified']);

// ini untuk masing2 profile role
Route::get('/atasan/profile', [AtasanController::class, 'profile'])->name('atasan.profile');
Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
Route::post('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
Route::get('/siswa/profile', [SiswaController::class, 'profile'])->name('siswa.profile');

Route::post('update-user/{nis}/{tanggal_lahir}', [UserController::class, 'updateOrInsertUser']);

Route::prefix('admin')->name('admin.')->group(function () {
    // untuk halaman awal pendaftaran
    Route::get('/pendaftaran', [\App\Http\Controllers\Admin\PendaftaranController::class, 'index'])->name('pendaftaran');
    Route::get('/pendaftaran/pendaftar', [\App\Http\Controllers\Admin\PendaftaranController::class, 'pendaftarIndex'])
        ->name('pendaftaran.pendaftarIndex');

    // untuk halaman detail kursus
    Route::get('/pendaftaran/{kursus_id}/detail', [\App\Http\Controllers\Admin\PendaftaranController::class, 'detail'])->name('pendaftaran.detail');

    // untuk halaman formulir gabungan
    Route::get('/pendaftaran/{kursus_id}/daftar', [\App\Http\Controllers\Admin\PendaftaranController::class, 'formulir'])->name('pendaftaran.formulir');

    // POST simpan tiap step
    Route::post('/pendaftaran/{kursus_id}/data-diri', [\App\Http\Controllers\Admin\PendaftaranController::class, 'storeDataDiri'])->name('pendaftaran.storeDataDiri');
    Route::post('/pendaftaran/{kursus_id}/jadwal', [\App\Http\Controllers\Admin\PendaftaranController::class, 'storeJadwal'])->name('pendaftaran.storeJadwal');
    Route::post('/pendaftaran/{kursus_id}/fasilitas', [\App\Http\Controllers\Admin\PendaftaranController::class, 'storeFasilitas'])->name('pendaftaran.storeFasilitas');
    Route::post('/pendaftaran/{kursus_id}/pembayaran', [\App\Http\Controllers\Admin\PendaftaranController::class, 'storePembayaran'])->name('pendaftaran.storePembayaran');

    // untuk Halaman selesai
    Route::get('/pendaftaran/selesai', [\App\Http\Controllers\Admin\PendaftaranController::class, 'selesai'])->name('pendaftaran.selesai');

    // untuk inventais
    Route::get('/inventaris', [InventarisController::class, 'index'])->name('inventaris.index');
    Route::get('/inventaris/create', [InventarisController::class, 'create'])->name('inventaris.create');
    Route::post('/inventaris', [InventarisController::class, 'store'])->name('inventaris.store');
    Route::resource('inventaris', InventarisController::class)->parameters(['inventaris' => 'barang']);

    //untuk arsip surat
    Route::get('arsip-surat', [\App\Http\Controllers\Admin\ArsipSuratController::class, 'index'])->name('arsip.index');
    Route::get('arsip-surat/{kategori}/create', [\App\Http\Controllers\Admin\ArsipSuratController::class, 'create'])
        ->whereIn('kategori', ['masuk', 'keluar'])
        ->name('arsip.create');
    Route::post('arsip-surat/{kategori}', [\App\Http\Controllers\Admin\ArsipSuratController::class, 'store'])
        ->whereIn('kategori', ['masuk', 'keluar'])
        ->name('arsip.store');
    Route::get('arsip-surat/{arsipSurat}', [\App\Http\Controllers\Admin\ArsipSuratController::class, 'show'])->name('arsip.show');
    Route::get('arsip-surat/{arsipSurat}/edit', [\App\Http\Controllers\Admin\ArsipSuratController::class, 'edit'])->name('arsip.edit');
    Route::put('arsip-surat/{arsipSurat}', [\App\Http\Controllers\Admin\ArsipSuratController::class, 'update'])->name('arsip.update');
    Route::delete('arsip-surat/{arsipSurat}', [\App\Http\Controllers\Admin\ArsipSuratController::class, 'destroy'])->name('arsip.destroy');

    // untuk Transaksi
    Route::get('/transaksi', [\App\Http\Controllers\Admin\TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create/{jenis}', [\App\Http\Controllers\Admin\TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi/store', [\App\Http\Controllers\Admin\TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{id}/edit', [\App\Http\Controllers\Admin\TransaksiController::class, 'edit'])->name('transaksi.edit');
    Route::put('/transaksi/{id}', [\App\Http\Controllers\Admin\TransaksiController::class, 'update'])->name('transaksi.update');
    Route::delete('/transaksi/{id}', [\App\Http\Controllers\Admin\TransaksiController::class, 'destroy'])->name('transaksi.destroy');

    //untuk Instruktur
    Route::get('/instruktur', [InstrukturController::class, 'index'])->name('instruktur.index');
    Route::get('/instruktur/create', [InstrukturController::class, 'create'])->name('instruktur.create');
    Route::post('/instruktur', [InstrukturController::class, 'store'])->name('instruktur.store');
    Route::resource('instruktur', InstrukturController::class);

    // ini Nilai di instruktur
    Route::get('/nilai', [NilaiController::class, 'index'])->name('instruktur.nilai.index');

    //ini sertif
    Route::resource('sertifikat', SertifikatController::class);
    Route::post('/sertifikat/{id}/status', [SertifikatController::class, 'updateStatus'])->name('sertifikat.updateStatus');

    //ini data siswa
    Route::resource('siswa', \App\Http\Controllers\Admin\DetailSiswaController::class);

    //jadwal
    Route::prefix('jadwal')->name('jadwal.')->group(function () {

        Route::get('/', function () {
            return view('admin.jadwal.index');
        })->name('index');

        // siswa
        Route::get('/siswa', function () {
            return view('admin.jadwal.siswa.index');
        })->name('siswa');
        Route::get('/siswa/events', [CalendarController::class, 'events'])->name('siswa.events');
        Route::put('/siswa/{id}', [CalendarController::class, 'updateSesi'])->name('siswa.update');

        // instruktur
        Route::get('/instruktur', function () {
            return view('admin.jadwal.instruktur.index');
        })->name('instruktur');
        Route::get('/instruktur/events', [CalendarController::class, 'eventsInstruktur'])->name('instruktur.events');
        Route::get('/instruktur/jadwal/create', [InstrukturJadwalController::class, 'create'])->name('instruktur.jadwal.create');
        Route::post('/instruktur/jadwal', [InstrukturJadwalController::class, 'store'])->name('instruktur.jadwal.store');
        Route::put('/instruktur/{id}', [CalendarController::class, 'updateSesi'])->name('instruktur.update');

        // fasilitas
        Route::get('/fasilitas', [FasilitasJadwalController::class, 'index'])->name('fasilitas');
        Route::get('/fasilitas/events', [FasilitasJadwalController::class, 'events'])->name('fasilitas.events');
        Route::get('/fasilitas/jadwal/create', [FasilitasJadwalController::class, 'create'])->name('fasilitas.jadwal.create');
        Route::post('/fasilitas/jadwal', [FasilitasJadwalController::class, 'store'])->name('fasilitas.jadwal.store');
        Route::get('/fasilitas/{id}/edit', [FasilitasJadwalController::class, 'edit'])->name('fasilitas.edit');
        Route::put('/fasilitas/{id}', [FasilitasJadwalController::class, 'update'])->name('fasilitas.update');
        Route::delete('/fasilitas/{id}', [FasilitasJadwalController::class, 'destroy'])->name('fasilitas.destroy');
        Route::get('/fasilitas/list', [FasilitasJadwalController::class, 'listBarang'])->name('fasilitas.list');
    });
});

// ini atasan tidak ada verfikasi email
Route::prefix('atasan')->name('atasan.')->middleware('role:atasan')->group(function () {
    Route::get('/tambahadmin', [KelolaAdminController::class, 'index'])->name('tambahadmin.index');
    Route::get('/tambahadmin/create', [KelolaAdminController::class, 'create'])->name('tambahadmin.create');
    Route::post('/tambahadmin', [KelolaAdminController::class, 'store'])->name('tambahadmin.store');
    Route::get('/tambahadmin/{user}', [KelolaAdminController::class, 'show'])->name('tambahadmin.show');
    Route::get('/tambahadmin/{user}/edit', [KelolaAdminController::class, 'edit'])->name('tambahadmin.edit');
    Route::put('/tambahadmin/{user}', [KelolaAdminController::class, 'update'])->name('tambahadmin.update');
    Route::delete('/tambahadmin/{user}', [KelolaAdminController::class, 'destroy'])->name('tambahadmin.destroy');
    Route::post('/tambahadmin/{user}/reset-password', [KelolaAdminController::class, 'resetPassword'])->name('tambahadmin.reset-password');
});

// ini atasan ada verifikasi email
Route::prefix('atasan')->name('atasan.')->middleware(['role:atasan', 'verified'])->group(function () {
    Route::get('/monitoring', [AtasanController::class, 'monitoring'])->name('monitoring');
    Route::get('/transaksi', [AtasanTransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaksi}', [AtasanTransaksiController::class, 'show'])->name('transaksi.show');
    Route::get('/inventaris', [AtasanInventarisController::class, 'index'])->name('inventaris.index');
    Route::get('/inventaris/{barang}', [AtasanInventarisController::class, 'show'])->name('inventaris.show');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/download-pdf', [LaporanController::class, 'downloadPdf'])->name('laporan.downloadPdf');
    Route::get('/laporan/inventaris', function () {
        return redirect()->to(route('atasan.laporan.index') . '#inventaris');
    })->name('laporan.inventaris');
    Route::get('/laporan/transaksi', function () {
        return redirect()->to(route('atasan.laporan.index') . '#transaksi');
    })->name('laporan.transaksi');
    Route::get('/laporan/surat', function () {
        return redirect()->to(route('atasan.laporan.index') . '#surat');
    })->name('laporan.surat');
    Route::get('/laporan/export/{type}', [LaporanController::class, 'export'])->name('atasan.laporan.export');
    Route::get('/laporan/export/{type}/{format}', [LaporanController::class, 'export'])->name('atasan.laporan.export');
    Route::get('/laporan/download-pdf', [LaporanController::class, 'downloadPdf'])->name('atasan.laporan.download-pdf');
    Route::get('/profile', [AtasanController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [AtasanController::class, 'updateProfile'])->name('profile.update');
});


Route::middleware(['auth', 'role:instruktur', 'verified'])->prefix('instruktur')->name('instruktur.')->group(function () {
    Route::get('/', [ControllersInstrukturController::class, 'index'])->name('index');
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
    Route::get('/nilai/create', [NilaiController::class, 'create'])->name('nilai.create');
    Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');
    Route::get('/nilai/{id}/edit', [NilaiController::class, 'edit'])->name('nilai.edit');
    Route::put('/nilai/{id}', [NilaiController::class, 'update'])->name('nilai.update');
    
    Route::get('/profile', [ControllersInstrukturController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [ControllersInstrukturController::class, 'updateProfile'])->name('profile.update');
    
    Route::prefix('jadwal')->name('jadwal.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Instruktur\InstrukturJadwalController::class, 'index'])->name('index');
        Route::get('/events', [\App\Http\Controllers\Instruktur\InstrukturJadwalController::class, 'events'])->name('events');
        Route::get('/{id}/edit', [\App\Http\Controllers\Instruktur\InstrukturJadwalController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Instruktur\InstrukturJadwalController::class, 'update'])->name('update');
    });
});

Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/jadwal-kelas', [SiswaController::class, 'jadwalKelas'])->name('siswa.jadwal');
    Route::get('/jadwal-kelas/events', [SiswaController::class, 'jadwalEvents'])->name('siswa.jadwal.events');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('verify/{id}/{hash}', [AuthController::class, 'verify'])->name('verification.verify');
