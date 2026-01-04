<?php

use App\Http\Controllers\AllPagesController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProsedurController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TatibController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/prosedur', [ProsedurController::class, 'index']);
Route::get('/tatib', [TatibController::class, 'index']);
Route::get('/program-khusus', [AllPagesController::class, 'prokus']);
Route::get('/sistem-pendidikan', [AllPagesController::class, 'sispen']);
Route::get('/tenaga-pengajar', [AllPagesController::class, 'pengajar']);
Route::get('/kitab-kajian', [AllPagesController::class, 'kitab']);
Route::get('/aktivitas', [AllPagesController::class, 'aktivitas']);

Route::get('/daftar', [RegistrationController::class, 'index']);
Route::post('/send-registration', [RegistrationController::class, 'store']);

Route::get('/login', [DashboardController::class, 'login'])->middleware('guest')->name('login');
Route::post('/authanticate', [DashboardController::class, 'authanticate']);

Route::group(['prefix' => 'dashboard', 'middleware' => ['auth']], function () {
    Route::get('/payment', [PaymentController::class, 'index']);
    Route::get('/profile', [ProfileController::class, 'index']);
    Route::get('/home', [DashboardController::class, 'index']);
    Route::get('/santri-daftar', [ArsipController::class, 'santriDaftar']);
    Route::get('/santri-tetap', [ArsipController::class, 'santriTetap']);
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi.index');
});

Route::group(['middleware' => ['auth']], function () {
    Route::delete('/del-registration/{id}', [RegistrationController::class, 'destroy']);
    Route::get('/logout', [DashboardController::class, 'logout']);
});

Route::patch('/payments/update/{id}', [PaymentController::class, 'upbukti'])->name('payment.upbukti');

Route::delete('/notifikasi/hapus/{id}', [NotificationController::class, 'destroy'])->name('notifikasi.destroy');
Route::delete('/notifikasi/del-all', [NotificationController::class, 'destroyAll'])->name('notifikasi.destroyAll');
Route::get('/send-notifikasi', [NotificationController::class, 'showForm'])->name('send.notifikasi.form');
Route::get('/notifikasi', [NotificationController::class, 'showNotificationForm'])->name('show.notifikasi');
Route::post('/send-notifikasi', [NotificationController::class, 'sendNotification'])->name('send.notifikasi');
Route::post('/payments/update', [PaymentController::class, 'update'])->name('payment.update');
Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('payment.destroy');


Route::get('/export/santri', [ExportController::class, 'exportSantri'])->name('export.santri');
Route::get('/generate-docx', [DocumentController::class, 'generateDocx'])->name('generate.docx');

Route::get('/download-docx/{filename}', [DocumentController::class, 'downloadDocx'])->name('download.docx');



Route::group(['prefix' => 'api'], function () {
    Route::get('/data-santri', [ApiController::class, 'getDataSantri']);
    Route::get('/payment-growth', [ApiController::class, 'getPaymentGrowth']);
});

Route::get('/storage/{filename}', function ($filename) {
    $path = storage_path('app/public/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    $file = file_get_contents($path);
    $type = mime_content_type($path);

    return Response::make($file, 200)->header("Content-Type", $type);
})->where('filename', '.*');
