<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/login', fn () => view('login'));
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'password' => ['required', 'string'],
    ]);
    $adminPassword = config('dashboard.admin_password');
    if (is_string($adminPassword) && $adminPassword !== '' && hash_equals($adminPassword, $credentials['password'])) {
        $request->session()->put('admin_authenticated', true);
        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    return back()->withErrors(['password' => 'The password is incorrect.']);
});
Route::post('/logout', function (Request $request) {
    $request->session()->forget('admin_authenticated');
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
});

Route::get('/', fn () => redirect()->route('dashboard'))->middleware('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('dashboard')
    ->name('dashboard');
Route::post('/dashboard/orders', [DashboardController::class, 'store'])
    ->middleware('dashboard')
    ->name('dashboard.orders.store');
Route::patch('/dashboard/orders/{order}', [DashboardController::class, 'update'])
    ->middleware('dashboard')
    ->name('dashboard.orders.update');
Route::patch('/dashboard/orders/{order}/status', [DashboardController::class, 'updateStatus'])
    ->middleware('dashboard')
    ->name('dashboard.orders.status');
Route::patch('/dashboard/orders/{order}/note', [DashboardController::class, 'updateNote'])
    ->middleware('dashboard')
    ->name('dashboard.orders.note');
Route::delete('/dashboard/orders/{order}', [DashboardController::class, 'destroy'])
    ->middleware('dashboard')
    ->name('dashboard.orders.destroy');
