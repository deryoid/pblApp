<?php

use App\Http\Controllers\Admin\DataDosenAdminController;
use App\Http\Controllers\Admin\DataKelompokAdminController;
use App\Http\Controllers\Admin\DataMahasiswaAdminController;
use App\Http\Controllers\Admin\EvaluasiController as AdminEval;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataKuliahAdminController;
use App\Http\Controllers\Admin\PenilaianEvaluasiController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\Admin\RubrikPenilaianController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Homepage SPA Showcase & Auth Routes
Route::get('/', [\App\Http\Controllers\ShowcaseController::class, 'index'])->name('home');
Route::get('/showcase/data', [\App\Http\Controllers\ShowcaseController::class, 'getData'])->name('showcase.data');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/login-form', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:30,1')->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Pendaftaran Mahasiswa & Dosen (Identifikasi Bank Data)
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:20,1')->name('register.attempt');
Route::get('/register/dosen', [RegisterController::class, 'showDosenRegistrationForm'])->name('register.dosen');
Route::post('/register/dosen', [RegisterController::class, 'registerDosen'])->middleware('throttle:20,1')->name('register.dosen.attempt');

// Lupa & Reset Kata Sandi via Kode Email
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetCode'])->middleware('throttle:10,1')->name('password.email');
Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->middleware('throttle:15,1')->name('password.update');
Route::post('/forgot-password/resend', [ForgotPasswordController::class, 'resendCode'])->middleware('throttle:5,1')->name('password.resend');

// Google OAuth routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// Public route untuk kunjungan mitra
Route::get('/kunjungan-mitra', [\App\Http\Controllers\Public\KunjunganMitraController::class, 'index'])->name('public.kunjungan.index');
Route::get('/kunjungan-mitra/data', [\App\Http\Controllers\Public\KunjunganMitraController::class, 'getData'])->middleware('throttle:60,1')->name('public.kunjungan.data');
Route::get('/kunjungan-mitra/{id}/bukti', [\App\Http\Controllers\Public\KunjunganMitraController::class, 'getBukti'])->middleware('throttle:60,1')->name('public.kunjungan.bukti');

// Public route untuk penilaian mitra
Route::get('/penilaian-mitra', [\App\Http\Controllers\Public\PenilaianMitraController::class, 'all'])->middleware('throttle:60,1')->name('public.penilaian-mitra.all');
Route::get('/penilaian-mitra/{card:uuid}', [\App\Http\Controllers\Public\PenilaianMitraController::class, 'index'])->middleware('throttle:60,1')->name('public.penilaian-mitra.index');
Route::post('/penilaian-mitra/{card:uuid}/submit', [\App\Http\Controllers\Public\PenilaianMitraController::class, 'submit'])->middleware('throttle:15,1')->name('public.penilaian-mitra.submit');
Route::get('/penilaian-mitra/{card:uuid}/data', [\App\Http\Controllers\Public\PenilaianMitraController::class, 'getData'])->middleware('throttle:60,1')->name('public.penilaian-mitra.data');

Route::prefix('admin')->middleware(['auth', 'admin', 'profile.complete'])->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index']);
    Route::get('/mitra-selesai', [App\Http\Controllers\Admin\DashboardController::class, 'mitraSelesai'])->name('admin.mitra-selesai');
    Route::get('/mitra-selesai/export', [App\Http\Controllers\Admin\DashboardController::class, 'mitraSelesaiExport'])->name('admin.mitra-selesai.export');

    // User (UUID-based binding)
    Route::get('user', [UserController::class, 'index'])->name('user.index');
    Route::get('user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('user', [UserController::class, 'store'])->name('user.store');
    Route::get('user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('user/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('user/{user}', [UserController::class, 'destroy'])->name('user.destroy');
    Route::post('user/{user}/reset-password', [UserController::class, 'resetPassword'])->name('user.reset-password');

    // Periode
    Route::get('periode', [PeriodeController::class, 'index'])->name('periode.index');
    Route::get('periode/create', [PeriodeController::class, 'create'])->name('periode.create');
    Route::post('periode', [PeriodeController::class, 'store'])->name('periode.store');
    Route::get('periode/{uuid}/edit', [PeriodeController::class, 'edit'])->name('periode.edit');
    Route::put('periode/{uuid}', [PeriodeController::class, 'update'])->name('periode.update');
    Route::delete('periode/{uuid}', [PeriodeController::class, 'destroy'])->name('periode.destroy');

    // Kelas
    Route::get('kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::get('kelas/create', [KelasController::class, 'create'])->name('kelas.create');
    Route::post('kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::get('kelas/{uuid}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
    Route::put('kelas/{uuid}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('kelas/{uuid}', [KelasController::class, 'destroy'])->name('kelas.destroy');

    // Mata Kuliah
    Route::get('matakuliah/import', [MataKuliahAdminController::class, 'importForm'])->name('matakuliah.import.form');
    Route::post('matakuliah/import', [MataKuliahAdminController::class, 'import'])->name('matakuliah.import');
    Route::get('matakuliah/template-excel', [MataKuliahAdminController::class, 'templateExcel'])->name('matakuliah.template.excel');
    Route::get('matakuliah/template-csv', [MataKuliahAdminController::class, 'templateCsv'])->name('matakuliah.template.csv');
    Route::resource('matakuliah', MataKuliahAdminController::class);

    // Rubrik Penilaian Dinamis
    Route::get('rubrik', [RubrikPenilaianController::class, 'index'])->name('rubrik.index');
    Route::get('rubrik/data', [RubrikPenilaianController::class, 'apiData'])->name('rubrik.data');
    Route::put('rubrik/skala/{skala}', [RubrikPenilaianController::class, 'update'])->name('rubrik.update');

    // Mahasiswa
    Route::get('mahasiswa/import', [DataMahasiswaAdminController::class, 'importForm'])->name('mahasiswa.import.form');
    Route::post('mahasiswa/import', [DataMahasiswaAdminController::class, 'import'])->name('mahasiswa.import');
    Route::get('mahasiswa/select2', [DataMahasiswaAdminController::class, 'select2'])->name('mahasiswa.select2');
    Route::post('mahasiswa/sync', [DataMahasiswaAdminController::class, 'sync'])->name('mahasiswa.sync');
    Route::get('/admin/mahasiswa/template-csv', function () {
        $csv = "Angkatan,NIM,Nama Mahasiswa,NIK,JK,Nama Ibu,Agama,Kelas,Tempat Lahir,Tanggal Lahir,Alamat,No. HP,Email Kampus\n"
            ."2024,C030324001,Budi Santoso,6301012005040001,L,Siti Aminah,Islam,2A,Pelaihari,2004-05-12,\"Jl. A. Yani KM 6, Pelaihari\",081234567890,c030324001@politala.ac.id\n"
            ."2024,C030324002,Ayu Lestari,6301016508040002,P,Nurul Hidayah,Islam,2B,Banjarmasin,2004-08-25,\"Jl. Gatot Subroto No. 15\",081398765432,c030324002@politala.ac.id\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template-mahasiswa.csv"',
        ]);
    })->name('mahasiswa.template.csv');
    Route::get('/admin/mahasiswa/template-excel', function () {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\MahasiswaTemplateExport, 'template-mahasiswa.xlsx');
    })->name('mahasiswa.template.excel');
    Route::get('mahasiswa/export', function () {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\MahasiswaPenelitianExport, 'penelitian-mahasiswa.xlsx');
    })->name('mahasiswa.export');
    Route::resource('mahasiswa', DataMahasiswaAdminController::class);

    // Bank Data Dosen
    Route::get('dosen/import', [DataDosenAdminController::class, 'importForm'])->name('dosen.import.form');
    Route::post('dosen/import', [DataDosenAdminController::class, 'import'])->name('dosen.import');
    Route::get('dosen/template-excel', [DataDosenAdminController::class, 'templateExcel'])->name('dosen.template.excel');
    Route::get('dosen/template-csv', [DataDosenAdminController::class, 'templateCsv'])->name('dosen.template.csv');
    Route::post('dosen/sync', [DataDosenAdminController::class, 'sync'])->name('dosen.sync');
    Route::post('dosen/generate-accounts', [DataDosenAdminController::class, 'generateAccounts'])->name('dosen.generate-accounts');
    Route::post('dosen/{dosen}/generate-account', [DataDosenAdminController::class, 'generateAccount'])->name('dosen.generate-account');
    Route::resource('dosen', DataDosenAdminController::class);

    // Kelompok
    Route::get('kelompok', [DataKelompokAdminController::class, 'index'])->name('kelompok.index');
    Route::get('kelompok/create', [DataKelompokAdminController::class, 'create'])->name('kelompok.create');
    Route::post('kelompok', [DataKelompokAdminController::class, 'store'])->name('kelompok.store');
    Route::get('kelompok/{uuid}', [DataKelompokAdminController::class, 'show'])->name('kelompok.show');
    Route::get('kelompok/{uuid}/edit', [DataKelompokAdminController::class, 'edit'])->name('kelompok.edit');
    Route::put('kelompok/{uuid}', [DataKelompokAdminController::class, 'update'])->name('kelompok.update');
    Route::delete('kelompok/{uuid}', [DataKelompokAdminController::class, 'destroy'])->name('kelompok.destroy');

    Route::get('/penilaian/{sesi}/rekap', [PenilaianEvaluasiController::class, 'rekap'])->name('penilaian.rekap');
    Route::post('/penilaian/score/save', [PenilaianEvaluasiController::class, 'saveScore'])->name('penilaian.score.save');
    /** =========================
     *  Evaluasi (BERSIH & RAPIH)
     *  ========================= */
    Route::prefix('evaluasi')->name('admin.evaluasi.')->group(function () {

        // Daftar kelompok evaluasi
        Route::get('/', [AdminEval::class, 'index'])->name('index');

        // Nilai final per mahasiswa
        Route::get('nilai-final', [AdminEval::class, 'nilaiFinal'])->name('nilai-final');

        // Detail evaluasi per kelompok (binding by UUID)
        Route::get('kelompok/{kelompok:uuid}', [AdminEval::class, 'showKelompok'])->name('kelompok.show');

        // Jadwal evaluasi dihapus karena tidak ada kolom jadwal, lokasi, status
        // Route::get('kelompok/{kelompok:uuid}/schedule', [AdminEval::class, 'scheduleForm'])->name('schedule.form');
        // Route::patch('{evaluasi}/schedule', [AdminEval::class, 'scheduleSave'])->name('schedule.save');

        // Pengaturan evaluasi
        Route::get('settings', [AdminEval::class, 'settings'])->name('settings');
        Route::post('settings', [AdminEval::class, 'saveSettings'])->name('settings.save');

        // Jadwal massal dihapus
        // Route::get('evaluasi/jadwal-massal', [AdminEval::class, 'scheduleBulkForm'])->name('schedule.bulk.form');
        // Route::post('evaluasi/jadwal-massal', [AdminEval::class, 'scheduleBulk'])->name('schedule.bulk');

        // Aksi mulai/selesai dihapus karena tidak ada status
        // Route::patch('{evaluasi}/start', [AdminEval::class, 'start'])->name('start');
        // Route::patch('{evaluasi}/finish', [AdminEval::class, 'finish'])->name('finish');

        // Project timeline & export
        Route::get('project/{kelompok:uuid}/timeline', [AdminEval::class, 'projectTimeline'])->name('project.timeline');
        Route::get('project/{kelompok:uuid}/export', [AdminEval::class, 'projectExport'])->name('project.export');

        // Board: drag & drop (kolom & kartu)
        Route::post('project/reorder', [AdminEval::class, 'reorderProjectCard'])->name('project.reorder');
        Route::post('lists/reorder', [AdminEval::class, 'reorderProjectLists'])->name('lists.reorder');

        // Quick action: progress & status kartu & tambah/edit proyek
        Route::post('kelompok/{kelompok}/project', [AdminEval::class, 'storeProject'])->name('project.store');
        Route::get('project/{card}', [AdminEval::class, 'showProject'])->name('project.show');
        Route::post('project/{card}/progress', [AdminEval::class, 'updateProjectProgress'])->name('project.progress');
        Route::delete('project/{card}', [AdminEval::class, 'destroyProject'])->name('project.destroy');
        Route::match(['post', 'put'], 'project/{card}/update', [AdminEval::class, 'updateProject'])->name('project.update');
        Route::match(['post', 'put'], 'project/{card}', [AdminEval::class, 'updateProject'])->name('project.update.alt');
        Route::post('project/{card}/status', [AdminEval::class, 'updateProjectStatus'])->name('project.status');

        // Penilaian (AJAX)
        Route::post('evaluasi/{evaluasi}/absensi', [AdminEval::class, 'saveAbsensi'])->name('absensi.save');
        Route::post('evaluasi/{evaluasi}/ap', [AdminEval::class, 'saveAP'])->name('ap.save');
        Route::post('evaluasi/{evaluasi}/indikator', [AdminEval::class, 'saveSesiIndikators'])->name('indikator.save');

        // Penilaian per proyek (per card)
        Route::post('project/{card}/grade/dosen', [AdminEval::class, 'saveProjectGradeDosen'])->name('project.grade.dosen');
        Route::post('project/{card}/grade/mitra', [AdminEval::class, 'saveProjectGradeMitra'])->name('project.grade.mitra');
        Route::post('aktivitas/{list}/status', [AdminEval::class, 'updateAktivitasStatus'])->name('aktivitas.status');

        // CRUD Evaluasi Dosen
        Route::get('penilaian-dosen/show-by-project/{project}', [AdminEval::class, 'getPenilaianDosenByProject'])->name('penilaian-dosen.show-by-project');
        Route::post('penilaian-dosen', [AdminEval::class, 'storePenilaianDosen'])->name('penilaian-dosen.store');
        Route::post('penilaian-dosen/batch-store', [AdminEval::class, 'batchStorePenilaianDosen'])->name('penilaian-dosen.batch-store');
        Route::put('penilaian-dosen/{penilaian}', [AdminEval::class, 'updatePenilaianDosen'])->name('penilaian-dosen.update');
        Route::delete('penilaian-dosen/{penilaian}', [AdminEval::class, 'destroyPenilaianDosen'])->name('penilaian-dosen.destroy');

        // CRUD Evaluasi Mitra (AJAX)
        Route::get('penilaian-mitra/show-by-project/{project}', [AdminEval::class, 'getPenilaianMitraByProject'])->name('penilaian-mitra.show-by-project');

        // CRUD Evaluasi Nilai AP
        Route::get('nilai-ap/show-by-evaluasi-master/{evaluasiMaster}', [AdminEval::class, 'getNilaiAPByEvaluasiMaster'])->name('nilai-ap.show-by-evaluasi-master');
        Route::get('nilai-ap/show-by-aktivitas-list/{aktivitasList}', [AdminEval::class, 'getNilaiAPByAktivitasList'])->name('nilai-ap.show-by-aktivitas-list')->where('aktivitasList', '[0-9]+');
        Route::post('nilai-ap', [AdminEval::class, 'storeNilaiAP'])->name('nilai-ap.store');
        Route::post('nilai-ap/per-aktivitas-list', [AdminEval::class, 'storeNilaiAPPerAktivitasList'])->name('nilai-ap.store-per-aktivitas-list');
        Route::put('nilai-ap/{nilaiAP}', [AdminEval::class, 'updateNilaiAP'])->name('nilai-ap.update');
        Route::delete('nilai-ap/{nilaiAP}', [AdminEval::class, 'destroyNilaiAP'])->name('nilai-ap.destroy');
        Route::post('nilai-ap/batch-store', [AdminEval::class, 'batchStoreNilaiAP'])->name('nilai-ap.batch-store');

    });

    // Nilai
    Route::prefix('nilai')->name('admin.nilai.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\NilaiController::class, 'index'])->name('index');
        Route::get('/export', [\App\Http\Controllers\Admin\NilaiController::class, 'export'])->name('export');
    });

    // Riwayat PBL Mahasiswa
    Route::prefix('riwayat')->name('admin.riwayat.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\RiwayatPblAdminController::class, 'index'])->name('index');
        Route::get('/{mahasiswa:uuid}', [\App\Http\Controllers\Admin\RiwayatPblAdminController::class, 'show'])->name('show');
        Route::get('/{mahasiswa:uuid}/cetak', [\App\Http\Controllers\Admin\RiwayatPblAdminController::class, 'cetak'])->name('cetak');
    });

});

// Dosen / Penilai
Route::prefix('dosen')->middleware(['auth', 'dosen', 'profile.complete'])->name('dosen.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Dosen\DashboardController::class, 'index'])->name('dashboard');

    // Kelompok
    Route::prefix('kelompok')->name('kelompok.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Dosen\KelompokController::class, 'index'])->name('index');
        Route::get('{kelompok}', [\App\Http\Controllers\Dosen\KelompokController::class, 'show'])->name('show');
    });

    // Evaluasi
    Route::prefix('evaluasi')->name('evaluasi.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'index'])->name('index');
        Route::get('nilai-final', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'nilaiFinal'])->name('nilai-final');
        Route::get('rubrik', [RubrikPenilaianController::class, 'index'])->name('rubrik.index');
        Route::get('rubrik/data', [RubrikPenilaianController::class, 'apiData'])->name('rubrik.data');
        Route::get('settings', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'settings'])->name('settings');
        Route::post('settings/save', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'saveSettings'])->name('settings.save');

        Route::get('kelompok/{kelompok}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'showKelompok'])->name('showKelompok');
        Route::get('kelompok/{kelompok}/export', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'projectExport'])->name('projectExport');

        // Project management
        Route::post('project/reorder-card', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'reorderProjectCard'])->name('reorderProjectCard');
        Route::post('project/reorder-lists', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'reorderProjectLists'])->name('reorderProjectLists');
        Route::get('project/{card}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'showProject'])->name('project.show');
        Route::post('project/{card}/progress', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'updateProjectProgress'])->name('project.updateProgress');
        Route::post('project/{card}/status', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'updateProjectStatus'])->name('project.updateStatus');
        Route::match(['post', 'put'], 'project/{card}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'updateProject'])->name('project.update');
        Route::match(['post', 'put'], 'project/{card}/update', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'updateProject'])->name('project.update.alt');
        Route::delete('project/{card}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'destroyProject'])->name('project.destroy');

        // Penilaian Dosen
        Route::post('penilaian/dosen/{project}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'saveProjectGradeDosen'])->name('penilaian.dosen.save');
        Route::post('project/{card}/grade/dosen', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'saveProjectGradeDosen'])->name('project.grade.dosen');
        Route::get('penilaian/dosen/project/{project}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'getPenilaianDosenByProject'])->name('penilaian.dosen.project');
        Route::get('penilaian-dosen/show-by-project/{project}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'getPenilaianDosenByProject'])->name('penilaian-dosen.show-by-project');
        Route::post('penilaian/dosen', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'storePenilaianDosen'])->name('penilaian.dosen.store');
        Route::post('penilaian/dosen/batch', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'batchStorePenilaianDosen'])->name('penilaian.dosen.batch');
        Route::put('penilaian/dosen/{penilaian}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'updatePenilaianDosen'])->name('penilaian.dosen.update');
        Route::delete('penilaian/dosen/{penilaian}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'destroyPenilaianDosen'])->name('penilaian.dosen.destroy');

        // Penilaian Mitra
        Route::post('penilaian/mitra/{project}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'saveProjectGradeMitra'])->name('penilaian.mitra.save');
        Route::post('project/{card}/grade/mitra', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'saveProjectGradeMitra'])->name('project.grade.mitra');
        Route::get('penilaian/mitra/project/{project}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'getPenilaianMitraByProject'])->name('penilaian.mitra.project');
        Route::get('penilaian-mitra/show-by-project/{project}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'getPenilaianMitraByProject'])->name('penilaian-mitra.show-by-project');

        // Penilaian AP
        Route::post('penilaian/ap', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'storeNilaiAP'])->name('penilaian.ap.store');
        Route::post('penilaian/ap/batch', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'batchStoreNilaiAP'])->name('penilaian.ap.batch');
        Route::get('penilaian/ap/evaluasi-master/{evaluasiMaster}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'getNilaiAPByEvaluasiMaster'])->name('penilaian.ap.evaluasiMaster');
        Route::get('penilaian/ap/aktivitas-list/{aktivitasList}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'getNilaiAPByAktivitasList'])->name('penilaian.ap.aktivitasList');
        Route::get('nilai-ap/show-by-aktivitas-list/{aktivitasList}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'getNilaiAPByAktivitasList'])->name('nilai-ap.show-by-aktivitas-list');
        Route::post('penilaian/ap/aktivitas-list', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'storeNilaiAPPerAktivitasList'])->name('penilaian.ap.storePerAktivitasList');
        Route::post('nilai-ap/per-aktivitas-list', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'storeNilaiAPPerAktivitasList'])->name('nilai-ap.store-per-aktivitas-list');
        Route::put('penilaian/ap/{nilaiAP}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'updateNilaiAP'])->name('penilaian.ap.update');
        Route::delete('penilaian/ap/{nilaiAP}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'destroyNilaiAP'])->name('penilaian.ap.destroy');

        // Aktivitas
        Route::post('aktivitas/{list}/status', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'updateAktivitasStatus'])->name('aktivitas.updateStatus');
        Route::post('aktivitas/{list}/status-alt', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'updateAktivitasStatus'])->name('aktivitas.status');
        Route::post('project/reorder', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'reorderProjectCard'])->name('project.reorder');
        Route::post('lists/reorder', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'reorderProjectLists'])->name('lists.reorder');
    });

    // Nilai
    Route::prefix('nilai')->name('nilai.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Dosen\NilaiController::class, 'index'])->name('index');
    });

    // Riwayat PBL Mahasiswa
    Route::prefix('riwayat')->name('riwayat.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Dosen\RiwayatPblDosenController::class, 'index'])->name('index');
        Route::get('/{mahasiswa:uuid}', [\App\Http\Controllers\Dosen\RiwayatPblDosenController::class, 'show'])->name('show');
        Route::get('/{mahasiswa:uuid}/cetak', [\App\Http\Controllers\Dosen\RiwayatPblDosenController::class, 'cetak'])->name('cetak');
    });
});

// Legacy Evaluator Redirects & Aliases (for backward compatibility)
Route::prefix('evaluator')->middleware(['auth', 'dosen', 'profile.complete'])->group(function () {
    Route::get('/', fn () => redirect()->route('dosen.dashboard'));
    Route::get('kelompok', fn () => redirect()->route('dosen.kelompok.index'))->name('evaluator.kelompok.index');
    Route::get('kelompok/{kelompok}', fn ($kelompok) => redirect()->route('dosen.kelompok.show', $kelompok))->name('evaluator.kelompok.show');
    Route::get('evaluasi', fn () => redirect()->route('dosen.evaluasi.index'))->name('evaluator.evaluasi.index');
    Route::get('evaluasi/nilai-final', fn () => redirect()->route('dosen.evaluasi.nilai-final'))->name('evaluator.evaluasi.nilai-final');
    Route::get('evaluasi/rubrik', fn () => redirect()->route('dosen.evaluasi.rubrik.index'))->name('evaluator.evaluasi.rubrik.index');
    Route::get('evaluasi/rubrik/data', [RubrikPenilaianController::class, 'apiData'])->name('evaluator.evaluasi.rubrik.data');
    Route::get('evaluasi/settings', fn () => redirect()->route('dosen.evaluasi.settings'))->name('evaluator.evaluasi.settings');
    Route::post('evaluasi/settings/save', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'saveSettings'])->name('evaluator.evaluasi.settings.save');
    Route::get('evaluasi/kelompok/{kelompok}', fn ($kelompok) => redirect()->route('dosen.evaluasi.showKelompok', $kelompok))->name('evaluator.evaluasi.showKelompok');
    Route::get('evaluasi/kelompok/{kelompok}/export', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'projectExport'])->name('evaluator.evaluasi.projectExport');
    Route::get('evaluasi/project/{card}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'showProject'])->name('evaluator.evaluasi.project.show');

    Route::post('evaluasi/penilaian/dosen/{project}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'saveProjectGradeDosen'])->name('evaluator.evaluasi.penilaian.dosen.save');
    Route::get('evaluasi/penilaian/dosen/project/{project}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'getPenilaianDosenByProject'])->name('evaluator.evaluasi.penilaian.dosen.project');
    Route::post('evaluasi/penilaian/dosen', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'storePenilaianDosen'])->name('evaluator.evaluasi.penilaian.dosen.store');
    Route::post('evaluasi/penilaian/dosen/batch', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'batchStorePenilaianDosen'])->name('evaluator.evaluasi.penilaian.dosen.batch');
    Route::put('evaluasi/penilaian/dosen/{penilaian}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'updatePenilaianDosen'])->name('evaluator.evaluasi.penilaian.dosen.update');
    Route::delete('evaluasi/penilaian/dosen/{penilaian}', [\App\Http\Controllers\Dosen\EvaluasiController::class, 'destroyPenilaianDosen'])->name('evaluator.evaluasi.penilaian.dosen.destroy');

    Route::get('nilai', fn () => redirect()->route('dosen.nilai.index'))->name('evaluator.nilai.index');
    Route::get('riwayat', fn () => redirect()->route('dosen.riwayat.index'))->name('evaluator.riwayat.index');
    Route::get('riwayat/{mahasiswa:uuid}', fn ($m) => redirect()->route('dosen.riwayat.show', $m))->name('evaluator.riwayat.show');
    Route::get('riwayat/{mahasiswa:uuid}/cetak', [\App\Http\Controllers\Dosen\RiwayatPblDosenController::class, 'cetak'])->name('evaluator.riwayat.cetak');
});

// Mahasiswa
Route::prefix('mahasiswa')->middleware(['auth', 'mahasiswa', 'profile.complete'])->group(function () {
    Route::get('/', fn () => view('mahasiswa.index'));

    // Kelompok Mahasiswa & Invitasi
    Route::prefix('kelompok')->name('mahasiswa.kelompok.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\KelompokController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Mahasiswa\KelompokController::class, 'store'])->name('store');
        Route::post('invite', [\App\Http\Controllers\Mahasiswa\KelompokController::class, 'invite'])->name('invite');
        Route::post('invite/{request:uuid}/accept', [\App\Http\Controllers\Mahasiswa\KelompokController::class, 'acceptInvite'])->name('invite.accept');
        Route::post('invite/{request:uuid}/reject', [\App\Http\Controllers\Mahasiswa\KelompokController::class, 'rejectInvite'])->name('invite.reject');
        Route::delete('invite/{request:uuid}', [\App\Http\Controllers\Mahasiswa\KelompokController::class, 'cancelInvite'])->name('invite.cancel');
    });

    // Kunjungan Mitra
    Route::resource('kunjungan', \App\Http\Controllers\Mahasiswa\KunjunganMitraController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->names('mahasiswa.kunjungan');

    // AJAX endpoint for kunjungan bukti
    Route::get('kunjungan/{id:uuid}/bukti', [\App\Http\Controllers\Mahasiswa\KunjunganMitraController::class, 'getBukti'])->name('mahasiswa.kunjungan.bukti');

    // AJAX endpoint for dashboard data
    Route::get('kunjungan/data', [\App\Http\Controllers\Mahasiswa\KunjunganMitraController::class, 'getDataForDashboard'])->name('mahasiswa.kunjungan.data');

    // Board Proyek
    Route::get('proyek', [\App\Http\Controllers\Mahasiswa\ProyekController::class, 'index'])->name('proyek.index');
    Route::post('proyek/reorder', [\App\Http\Controllers\Mahasiswa\ProyekController::class, 'reorder'])->name('proyek.reorder');

    // List Proyek
    Route::post('proyek/lists/quick-setup', [\App\Http\Controllers\Mahasiswa\ProyekListController::class, 'quickSetup'])->name('proyek.lists.quick-setup');
    Route::post('proyek/lists', [\App\Http\Controllers\Mahasiswa\ProyekListController::class, 'store'])->name('proyek.lists.store');
    Route::put('proyek/lists/{list}', [\App\Http\Controllers\Mahasiswa\ProyekListController::class, 'update'])->name('proyek.lists.update');
    Route::delete('proyek/lists/{list}', [\App\Http\Controllers\Mahasiswa\ProyekListController::class, 'destroy'])->name('proyek.lists.destroy');
    Route::post('proyek/lists/reorder', [\App\Http\Controllers\Mahasiswa\ProyekListController::class, 'reorder'])->name('proyek.lists.reorder');

    // Card Proyek
    Route::post('proyek/cards', [\App\Http\Controllers\Mahasiswa\ProyekCardController::class, 'store'])->name('proyek.cards.store');
    Route::put('proyek/cards/{card}', [\App\Http\Controllers\Mahasiswa\ProyekCardController::class, 'update'])->name('proyek.cards.update');
    Route::delete('proyek/cards/{card}', [\App\Http\Controllers\Mahasiswa\ProyekCardController::class, 'destroy'])->name('proyek.cards.destroy');

    // Board Aktivitas
    Route::get('aktivitas', [\App\Http\Controllers\Mahasiswa\AktivitasController::class, 'index'])->name('aktivitas.index');
    Route::post('aktivitas/reorder', [\App\Http\Controllers\Mahasiswa\AktivitasController::class, 'reorder'])->name('aktivitas.reorder');

    // List Aktivitas
    Route::post('aktivitas/lists/quick-setup', [\App\Http\Controllers\Mahasiswa\AktivitasListController::class, 'quickSetup'])->name('aktivitas.lists.quick-setup');
    Route::post('aktivitas/lists', [\App\Http\Controllers\Mahasiswa\AktivitasListController::class, 'store'])->name('aktivitas.lists.store');
    Route::put('aktivitas/lists/{list}', [\App\Http\Controllers\Mahasiswa\AktivitasListController::class, 'update'])->name('aktivitas.lists.update');
    Route::delete('aktivitas/lists/{list}', [\App\Http\Controllers\Mahasiswa\AktivitasListController::class, 'destroy'])->name('aktivitas.lists.destroy');
    Route::post('aktivitas/lists/reorder', [\App\Http\Controllers\Mahasiswa\AktivitasListController::class, 'reorder'])->name('aktivitas.lists.reorder');

    // Card Aktivitas
    Route::post('aktivitas/cards', [\App\Http\Controllers\Mahasiswa\AktivitasCardController::class, 'store'])->name('aktivitas.cards.store');
    Route::put('aktivitas/cards/{card}', [\App\Http\Controllers\Mahasiswa\AktivitasCardController::class, 'update'])->name('aktivitas.cards.update');
    Route::delete('aktivitas/cards/{card}', [\App\Http\Controllers\Mahasiswa\AktivitasCardController::class, 'destroy'])->name('aktivitas.cards.destroy');

    // Nilai
    Route::prefix('nilai')->name('mahasiswa.nilai.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\NilaiController::class, 'index'])->name('index');
    });

    // Riwayat PBL Personal
    Route::prefix('riwayat')->name('mahasiswa.riwayat.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\RiwayatPblController::class, 'index'])->name('index');
        Route::get('/cetak', [\App\Http\Controllers\Mahasiswa\RiwayatPblController::class, 'cetak'])->name('cetak');
    });
});

// Profile (semua role)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Penugasan Dosen Penilai / Pembimbing & Mata Kuliah Proyek
Route::middleware(['auth', 'profile.complete'])->group(function () {
    Route::get('/project/{card}/verifikasi-status', [\App\Http\Controllers\ProjectVerifikasiController::class, 'getStatus'])->name('project.verifikasi.status');
    Route::post('/project/{card}/assign-dosen', [\App\Http\Controllers\ProjectVerifikasiController::class, 'assignDosen'])->name('project.dosen.assign');
    Route::post('/project/{card}/remove-dosen', [\App\Http\Controllers\ProjectVerifikasiController::class, 'removeDosen'])->name('project.dosen.remove');
    Route::post('/project/{card}/dosen-penilai', [\App\Http\Controllers\ProjectVerifikasiController::class, 'assignDosenPenilai'])->name('project.dosen-penilai.store');
    Route::delete('/project/{card}/dosen-penilai/{penilai}', [\App\Http\Controllers\ProjectVerifikasiController::class, 'removeDosenPenilai'])->name('project.dosen-penilai.destroy');
    Route::post('/project/{card}/attach-mata-kuliah', [\App\Http\Controllers\ProjectVerifikasiController::class, 'attachMataKuliah'])->name('project.mata-kuliah.attach');
    Route::delete('/project/{card}/detach-mata-kuliah/{mataKuliah}', [\App\Http\Controllers\ProjectVerifikasiController::class, 'detachMataKuliah'])->name('project.mata-kuliah.detach');
});
