<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PayrollSlipController;
use App\Http\Controllers\ReportPrintController;

Route::redirect('/', '/admin');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/payroll-details/{payrollDetail}/slip', [PayrollSlipController::class, 'show'])->name('payroll.slip');
    Route::get('/admin/reports/print', [ReportPrintController::class, 'show'])->name('reports.print');
});

// Utility route to help with shared hosting deployment
Route::get('/deploy-setup', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return 'Setup completed successfully! Storage linked and caches cleared.';
    } catch (\Exception $e) {
        return 'Error during setup: ' . $e->getMessage();
    }
});

// Fallback POST route for admin/login to handle cases where JavaScript (Livewire) fails to load/bypassed
Route::post('/admin/login', function (\Illuminate\Http\Request $request) {
    $email = $request->input('data.email') ?? $request->input('email');
    $password = $request->input('data.password') ?? $request->input('password');
    $remember = $request->filled('data.remember') || $request->filled('remember');

    if ($email && $password) {
        if (\Illuminate\Support\Facades\Auth::attempt(['email' => $email, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin');
        }
    }

    return redirect()->to('/admin/login')
        ->withErrors([
            'email' => 'Gagal masuk. Silakan muat ulang halaman ini dan coba lagi.',
        ])
        ->withInput($request->except(['data.password', 'password']));
});

