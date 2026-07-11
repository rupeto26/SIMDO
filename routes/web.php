<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentToolController;
use App\Http\Controllers\GenerateController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\MasterKantahController;
use App\Http\Controllers\MasterKanwilController;
use App\Http\Controllers\MasterPegawaiController;
use App\Http\Controllers\MasterWilayahController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\TemplatePlaceholderController;
use App\Http\Controllers\TemplateVersionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Administrator only: Master Data & Template Studio
    Route::middleware('role:administrator')->group(function () {
        Route::resource('master-pegawai', MasterPegawaiController::class)->except(['show']);
        Route::post('master-pegawai/{master_pegawai}/restore', [MasterPegawaiController::class, 'restore'])->name('master-pegawai.restore');

        Route::resource('master-kanwil', MasterKanwilController::class)->except(['show']);
        Route::post('master-kanwil/{master_kanwil}/restore', [MasterKanwilController::class, 'restore'])->name('master-kanwil.restore');

        Route::resource('master-kantah', MasterKantahController::class)->except(['show']);
        Route::post('master-kantah/{master_kantah}/restore', [MasterKantahController::class, 'restore'])->name('master-kantah.restore');

        Route::get('master-wilayah', [MasterWilayahController::class, 'index'])->name('master-wilayah.index');
        Route::post('master-wilayah/provinsi', [MasterWilayahController::class, 'storeProvinsi'])->name('master-wilayah.provinsi.store');
        Route::post('master-wilayah/kabupaten', [MasterWilayahController::class, 'storeKabupaten'])->name('master-wilayah.kabupaten.store');
        Route::post('master-wilayah/kecamatan', [MasterWilayahController::class, 'storeKecamatan'])->name('master-wilayah.kecamatan.store');
        Route::post('master-wilayah/kelurahan', [MasterWilayahController::class, 'storeKelurahan'])->name('master-wilayah.kelurahan.store');
        Route::get('master-wilayah/kabupaten-by-provinsi/{provinsi}', [MasterWilayahController::class, 'kabupatenByProvinsi'])->name('master-wilayah.kabupaten-by-provinsi');
        Route::get('master-wilayah/kecamatan-by-kabupaten/{kabupaten}', [MasterWilayahController::class, 'kecamatanByKabupaten'])->name('master-wilayah.kecamatan-by-kabupaten');
        Route::get('master-wilayah/kelurahan-by-kecamatan/{kecamatan}', [MasterWilayahController::class, 'kelurahanByKecamatan'])->name('master-wilayah.kelurahan-by-kecamatan');
        Route::get('master-wilayah/document-count', [MasterWilayahController::class, 'documentCount'])->name('master-wilayah.document-count');

        Route::resource('templates', TemplateController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::post('templates/{template}/restore', [TemplateController::class, 'restore'])->name('templates.restore');

        Route::post('templates/{template}/versions', [TemplateVersionController::class, 'store'])->name('templates.versions.store');
        Route::post('templates/{template}/versions/{version}/publish', [TemplateVersionController::class, 'publish'])->name('templates.versions.publish');
        Route::post('templates/{template}/versions/{version}/archive', [TemplateVersionController::class, 'archive'])->name('templates.versions.archive');

        Route::post('templates/{template}/versions/{version}/placeholders/detect', [TemplatePlaceholderController::class, 'detect'])->name('templates.placeholders.detect');
        Route::post('templates/{template}/versions/{version}/placeholders', [TemplatePlaceholderController::class, 'store'])->name('templates.placeholders.store');
        Route::put('templates/{template}/versions/{version}/placeholders/{placeholder}', [TemplatePlaceholderController::class, 'update'])->name('templates.placeholders.update');
        Route::delete('templates/{template}/versions/{version}/placeholders/{placeholder}', [TemplatePlaceholderController::class, 'destroy'])->name('templates.placeholders.destroy');

        // Template v2: fully separate named routes/URLs from Template Studio
        // (same underlying engine — see TemplateController@*V2 — but no
        // shared links between the two sections).
        Route::get('templates-v2', [TemplateController::class, 'indexV2'])->name('templates-v2.index');
        Route::get('templates-v2/create', [TemplateController::class, 'createV2'])->name('templates-v2.create');
        Route::post('templates-v2', [TemplateController::class, 'storeV2'])->name('templates-v2.store');
        Route::get('templates-v2/{template}', [TemplateController::class, 'show'])->name('templates-v2.show');
        Route::delete('templates-v2/{template}', [TemplateController::class, 'destroy'])->name('templates-v2.destroy');
        Route::post('templates-v2/{template}/restore', [TemplateController::class, 'restore'])->name('templates-v2.restore');

        Route::post('templates-v2/{template}/versions', [TemplateVersionController::class, 'store'])->name('templates-v2.versions.store');
        Route::post('templates-v2/{template}/versions/{version}/publish', [TemplateVersionController::class, 'publish'])->name('templates-v2.versions.publish');
        Route::post('templates-v2/{template}/versions/{version}/archive', [TemplateVersionController::class, 'archive'])->name('templates-v2.versions.archive');

        Route::post('templates-v2/{template}/versions/{version}/placeholders/detect', [TemplatePlaceholderController::class, 'detect'])->name('templates-v2.placeholders.detect');
        Route::post('templates-v2/{template}/versions/{version}/placeholders', [TemplatePlaceholderController::class, 'store'])->name('templates-v2.placeholders.store');
        Route::put('templates-v2/{template}/versions/{version}/placeholders/{placeholder}', [TemplatePlaceholderController::class, 'update'])->name('templates-v2.placeholders.update');
        Route::delete('templates-v2/{template}/versions/{version}/placeholders/{placeholder}', [TemplatePlaceholderController::class, 'destroy'])->name('templates-v2.placeholders.destroy');

        Route::delete('history/{document}', [HistoryController::class, 'destroy'])->name('history.destroy');
        Route::post('history/{document}/restore', [HistoryController::class, 'restore'])->name('history.restore');
        Route::delete('history/{document}/force', [HistoryController::class, 'forceDestroy'])->name('history.force-destroy');
        Route::post('history/bulk-destroy', [HistoryController::class, 'bulkDestroy'])->name('history.bulk-destroy');
        Route::post('history/bulk-force-destroy', [HistoryController::class, 'bulkForceDestroy'])->name('history.bulk-force-destroy');
    });

    // Administrator + Operator: Generate & Riwayat
    Route::middleware('role:administrator,operator')->group(function () {
        Route::get('generate', [GenerateController::class, 'index'])->name('generate.index');
        Route::get('generate/lookup/{datasource}/{id}', [GenerateController::class, 'lookup'])->name('generate.lookup');
        Route::get('generate/cascade/{datasource}/{parentId}', [GenerateController::class, 'cascadeOptions'])->name('generate.cascade');
        Route::get('generate/{template}', [GenerateController::class, 'create'])->name('generate.create');
        Route::post('generate/{template}', [GenerateController::class, 'store'])->name('generate.store');

        Route::get('history', [HistoryController::class, 'index'])->name('history.index');
        Route::get('history/{document}/docx', [HistoryController::class, 'downloadDocx'])->name('history.download-docx');
        Route::get('history/{document}/pdf', [HistoryController::class, 'downloadPdf'])->name('history.download-pdf');

        Route::get('document-tools', [DocumentToolController::class, 'index'])->name('document-tools.index');
        Route::get('document-tools/{tool}', [DocumentToolController::class, 'show'])->name('document-tools.show');
        Route::post('document-tools/{tool}', [DocumentToolController::class, 'process'])->name('document-tools.process');
    });
});
