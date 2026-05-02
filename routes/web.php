<?php

use App\Livewire\Dashboard;
use App\Livewire\UserReservations;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');

Route::get('/checkout/{plan}', [\App\Http\Controllers\Web\CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [\App\Http\Controllers\Web\CheckoutController::class, 'process'])->name('checkout.process');

// Dashboard routes (protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/reservations', UserReservations::class)->name('reservations');
    Route::get('/mvp-plan/{id}', \App\Livewire\MvpViewer::class)->name('mvp-plan.view');
    
    // Admin routes
    Route::get('/admin/health', \App\Livewire\Admin\HealthDashboard::class)->name('admin.health');
});

// Simple auth routes for development
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('dashboard');
    }

    return back()->withErrors([
        'email' => 'Las credenciales no coinciden con nuestros registros.',
    ])->onlyInput('email');
});

Route::get('/register', function () {
    return view('auth.register');
})->name('register')->middleware('paid.before.register');

Route::post('/register', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        'is_subscribed' => false,
    ]);

    \Illuminate\Support\Facades\Auth::login($user);

    // Si venía de elegir un plan, redirigir a checkout
    if ($request->session()->has('selected_plan')) {
        return redirect()->route('checkout', ['plan' => $request->session()->get('selected_plan')]);
    }

    return redirect()->route('dashboard');
});

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');
