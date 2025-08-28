<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

// Debug CSRF route
Route::get('/debug-csrf', function () {
    return [
        'csrf_token' => csrf_token(),
        'session_id' => session()->getId(),
        'session_driver' => config('session.driver'),
        'app_key' => config('app.key') ? 'SET' : 'NOT SET',
        '_token' => request()->session()->token(),
    ];
});

// Debug auth route
Route::get('/debug-auth', function () {
    $user = auth()->user();
    return [
        'authenticated' => auth()->check(),
        'user_id' => $user ? $user->id : null,
        'user_email' => $user ? $user->email : null,
        'user_role' => $user ? $user->role : null,
        'is_admin' => $user ? $user->isAdmin() : false,
        'session_id' => session()->getId(),
        'intended_url' => session()->get('url.intended'),
    ];
});

// Debug users route
Route::get('/debug-users', function () {
    $users = \App\Models\User::all(['id', 'name', 'email', 'role']);
    return [
        'total_users' => $users->count(),
        'users' => $users->toArray()
    ];
});

// Auto login admin for testing
Route::get('/auto-login-admin', function () {
    $admin = \App\Models\User::where('email', 'admin@nutrisiku.com')->first();
    if ($admin) {
        auth()->login($admin);

        // Debug login result
        $debugInfo = [
            'login_attempted' => true,
            'user_logged_in' => auth()->check(),
            'user_id' => auth()->id(),
            'user_email' => auth()->user() ? auth()->user()->email : null,
            'user_role' => auth()->user() ? auth()->user()->role : null,
            'is_admin' => auth()->user() ? auth()->user()->isAdmin() : false,
            'session_id' => session()->getId()
        ];

        // Store debug in session to check later
        session(['debug_login' => $debugInfo]);

        return redirect('/admin/dashboard');
    }
    return 'Admin not found';
});

// Debug login result
Route::get('/debug-login-result', function () {
    return [
        'current_auth' => [
            'authenticated' => auth()->check(),
            'user_id' => auth()->id(),
            'user_email' => auth()->user() ? auth()->user()->email : null,
            'user_role' => auth()->user() ? auth()->user()->role : null,
            'is_admin' => auth()->user() ? auth()->user()->isAdmin() : false,
        ],
        'session_debug' => session('debug_login'),
        'session_id' => session()->getId()
    ];
});

// Auto login user for testing
Route::get('/auto-login-user', function () {
    $user = \App\Models\User::where('email', 'test@test.com')->first();
    if ($user) {
        auth()->login($user);
        return redirect('/dashboard');
    }
    return 'User not found';
});

// Test login route
Route::get('/test-login', function () {
    return view('test-login');
})->middleware('guest')->name('test-login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'redirect.admin'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('blogs', AdminBlogController::class);
});

require __DIR__.'/auth.php';
