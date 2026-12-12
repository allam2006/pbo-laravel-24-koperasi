<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InstallmentController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SavingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\LoanController as MemberLoanController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\SavingController as MemberSavingController;
use App\Http\Controllers\Member\SimulationController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        /** @var User $user */
        $user = Auth::user();

        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('member.dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('members', MemberController::class);
        Route::resource('savings', SavingController::class)->except(['show']);

        Route::get('/loans', [AdminLoanController::class, 'index'])->name('loans.index');
        Route::get('/loans/{loan}', [AdminLoanController::class, 'show'])->name('loans.show');
        Route::post('/loans/{loan}/approve', [AdminLoanController::class, 'approve'])->name('loans.approve');
        Route::post('/loans/{loan}/reject', [AdminLoanController::class, 'reject'])->name('loans.reject');

        Route::post('/installments/{installment}/pay', [InstallmentController::class, 'pay'])->name('installments.pay');
        Route::get('/installments/{installment}/receipt', [InstallmentController::class, 'receipt'])->name('installments.receipt');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

Route::prefix('member')
    ->name('member.')
    ->middleware(['auth', 'role:member'])
    ->group(function (): void {
        Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/simulations', [SimulationController::class, 'index'])->name('simulations.index');
        Route::get('/loans', [MemberLoanController::class, 'index'])->name('loans.index');
        Route::get('/loans/create', [MemberLoanController::class, 'create'])->name('loans.create');
        Route::post('/loans', [MemberLoanController::class, 'store'])->name('loans.store');
        Route::get('/loans/{loan}', [MemberLoanController::class, 'show'])->name('loans.show');
        Route::get('/savings', [MemberSavingController::class, 'index'])->name('savings.index');
    });
