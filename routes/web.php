<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LokerController;
use App\Http\Controllers\FaceDescriptorController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Midtrans\Config;
use Midtrans\Snap;
use App\Http\Controllers\PaymentController;


// Halaman utama (Welcome)
Route::get('/', function () {
    return view('custom-welcome');
});

// Route khusus Payment (tidak pakai middleware auth)
Route::get('/payment/finish', [PaymentController::class, 'finish'])->name('payment.finish');
Route::get('/payment/error', [PaymentController::class, 'error'])->name('payment.error');
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::post('/payment/notification', [PaymentController::class, 'handleNotification']);


// Dashboard untuk User (role:user)
Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard'); // Bisa ganti dengan view user dashboard
    })->name('user.dashboard');

    // Menu user: akses loker
    //Daftar Loker untuk user
    Route::get('/lokers', [LokerController::class, 'index'])->name('user.lokers');
    //scan qrcode (buka loker)
    Route::get('/buka-loker', [LokerController::class, 'openLoker'])->name('lokers.open');
    //tutup loker
    Route::post('/lokers/{id}/close', [LokerController::class, 'closeLoker'])->name('lokers.close');
    Route::post('/lokers/{id}/mulai', [LokerController::class, 'mulaiPenitipan'])->name('lokers.mulai');
    Route::post('/lokers/{id}/akhiri', [LokerController::class, 'akhiriPenitipan'])->name('lokers.akhiri');
    
    //scan qr
    Route::get('/scan-qr', [LokerController::class, 'scanView'])->name('lokers.scan');

    // scan wajah (buka loker pakai face recognition)
    Route::get('/user/scan-wajah', [LokerController::class, 'scanWajah'])->name('user.scan.wajah');
    Route::get('/user/daftar-wajah', [LokerController::class, 'daftar'])->name('user.daftar.wajah'); 
    Route::get('/user/verifikasi-wajah', [LokerController::class, 'verifikasiWajah'])->name('user.verifikasi.wajah');
    Route::post('/buka-loker-wajah', [LokerController::class, 'bukaLokerDenganWajah'])->name('loker.buka.wajah');

    //simpan ke database
    Route::post('/save-face-descriptor', [FaceDescriptorController::class, 'store']);
    //verify
    Route::post('/verify-face', [FaceDescriptorController::class, 'verify']);
    Route::get('/get-face-descriptor', [FaceDescriptorController::class, 'getDescriptor']);

    // Route untuk melepaskan loker (release)
    Route::post('/lokers/{id}/release', [LokerController::class, 'release'])->name('lokers.release');

    //invoice
    Route::get('/invoice/{id}', [InvoiceController::class, 'show'])->name('user.invoice.show');
    Route::get('/invoice/{id}/download', [InvoiceController::class, 'download'])->name('user.invoice.download');

    //riwayat pemesanan
    Route::get('/riwayat', [LokerController::class, 'riwayat'])->name('user.riwayat');

    //hapus riwayat
    Route::delete('/riwayat/{id}', [LokerController::class, 'destroy'])->name('user.riwayat.destroy');

    //payment midtrans
    // Route::get('/payment/finish', [PaymentController::class, 'finish'])->name('payment.finish');
    // Route::get('/payment/error', [PaymentController::class, 'error'])->name('payment.error');
    // Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
});

// Dashboard untuk Admin (role:admin)
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Kelola loker
    Route::get('/admin/lokers', [AdminController::class, 'index'])->name('admin.lokers');
    Route::post('/admin/lokers/{id}/generate-qr', [AdminController::class, 'generateQR'])->name('admin.generateQR');

    //Buka loker langsung
    Route::post('/admin/lokers/{id}/open', [AdminController::class, 'openLoker'])->name('admin.openLoker');

    // Admin: aksi tambahan
    Route::post('/admin/lokers/{id}/force-close', [AdminController::class, 'forceClose'])->name('admin.forceClose');
    //Route::post('/admin/lokers/{id}/force-mulai', [AdminController::class, 'forceMulai'])->name('admin.forceMulai');
    Route::post('/admin/force-mulai/{id}', [AdminController::class, 'forceMulai'])->name('admin.forceMulai');
    Route::post('/admin/lokers/{id}/force-akhiri', [AdminController::class, 'forceAkhiri'])->name('admin.forceAkhiri');

    //Tutup Loker langsung
    Route::post('/admin/lokers/{id}/close', [AdminController::class, 'closeLoker'])->name('admin.closeLoker');

    //Tambah Loker
    Route::get('/admin/lokers/create', [LokerController::class, 'create'])->name('admin.lokers.create');
    Route::post('/admin/lokers/store', [AdminController::class, 'storeLoker'])->name('admin.storeLoker');

    //Hapus Loker
    Route::delete('/admin/lokers/{id}', [AdminController::class, 'destroy'])->name('admin.deleteLoker');
    
    //Edit Loker
    Route::put('/admin/loker/{id}', [AdminController::class, 'update'])->name('admin.updateLoker');

    //riwayat
    Route::get('/admin/riwayat-penitipan', [AdminController::class, 'riwayatPenitipan'])->name('admin.riwayatPenitipan');

    //hapus riwayat
    Route::delete('/admin/riwayat-penitipan/{id}', [AdminController::class, 'destroyRiwayat'])->name('admin.riwayat.destroy');

    //daftar user
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');

    //aksi daftar user
    Route::get('users/{id}/edit', [AdminController::class, 'edituser'])->name('admin.users.edit');
    Route::put('users/{id}', [AdminController::class, 'updateuser'])->name('admin.users.update');
    Route::delete('users/{id}', [AdminController::class, 'destroyuser'])->name('admin.users.destroy');
});

// Profile (bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect('/');
});

Route::get('/register/success', function () {
    return view('auth.register-success');
})->name('register.success');

Route::get('/midtrans-test', function () {
    Config::$serverKey = config('midtrans.server_key');
    Config::$isProduction = config('midtrans.is_production');
    Config::$isSanitized = true;
    Config::$is3ds = true;

    $params = [
        'transaction_details' => [
            'order_id' => rand(),
            'gross_amount' => 10000,
        ],
        'customer_details' => [
            'first_name' => 'Budi',
            'email' => 'budi@example.com',
        ],
    ];

    $snapToken = Snap::getSnapToken($params);
    return "Token berhasil dibuat: " . $snapToken;
});

// Route::post('/payment/create', [PaymentController::class, 'create'])->name('payment.create');
// Route::get('/payment/finish', [PaymentController::class, 'finish'])->name('payment.finish');
// Route::get('/payment/error', [PaymentController::class, 'error'])->name('payment.error');
// Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

// Route Auth (login/register/logout)
require __DIR__.'/auth.php';

