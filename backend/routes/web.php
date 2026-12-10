<?php

use App\Models\Order;
use Illuminate\Support\Facades\Route;

Route::get('/login', fn () => view('login'));
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'password' => ['required', 'string'],
    ]);
    $adminPassword = config('dashboard.admin_password');
    if (is_string($adminPassword) && $adminPassword !== '' && hash_equals($adminPassword, $credentials['password'])) {
        $request->session()->put('admin_authenticated', true);
        $request->session()->regenerate();
        return redirect('/dashboard');
    }
    return back()->withErrors(['password' => 'كلمة السر غير صحيحة']);
});
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    $request->session()->forget('admin_authenticated');
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
});

$dashboard = function () {
    $orders = Order::latest()->paginate(20);
    $stats = [
        'total' => Order::count(),
        'new' => Order::where('status', 'new')->count(),
        'confirmed' => Order::where('status', 'confirmed')->count(),
        'shipped' => Order::where('status', 'shipped')->count(),
        'delivered' => Order::where('status', 'delivered')->count(),
        'cancelled' => Order::where('status', 'cancelled')->count(),
        'revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
    ];
    return view('dashboard', compact('orders', 'stats'));
};

Route::get('/', $dashboard)->middleware('dashboard');
Route::get('/dashboard', $dashboard)->middleware('dashboard');

Route::patch('/dashboard/orders/{order}/status', function (\App\Models\Order $order, \Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'status' => ['required', 'in:new,confirmed,shipped,delivered,cancelled'],
        'note' => ['nullable', 'string', 'max:1000'],
    ]);
    $order->update($validated);
    return back();
})->middleware('dashboard');

Route::delete('/dashboard/orders/{order}', function (\App\Models\Order $order) {
    $order->delete();
    return back();
})->middleware('dashboard');
