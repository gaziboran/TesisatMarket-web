<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PlumberRequestController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/items', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/items/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/order', [OrderController::class, 'placeOrder'])->name('place.order');

    // Order Routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Ürün detay sayfası
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

    // Yorum işlemleri
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/comments/{comment}/reply', [CommentController::class, 'adminReply'])->name('comments.reply')->middleware('admin');

    // Plumber Request Routes
    Route::get('/plumber-requests', [PlumberRequestController::class, 'index'])->name('plumber_requests.index');
    Route::get('/plumber-requests/create', [PlumberRequestController::class, 'create'])->name('plumber_requests.create');
    Route::post('/plumber-requests/detect-unit', [PlumberRequestController::class, 'detectUnit'])->name('plumber_requests.detect_unit');
    Route::post('/plumber-requests', [PlumberRequestController::class, 'store'])->name('plumber_requests.store');
    Route::post('/plumber-requests/{plumberRequest}/review', [PlumberRequestController::class, 'review'])->name('plumber_requests.review');
    
    // Admin Plumber Request Routes
    Route::get('/admin/plumber-requests', [PlumberRequestController::class, 'adminIndex'])->name('plumber_requests.admin')->middleware('admin');
});

// Category Routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');

// Auth Actions
Route::post('/register', function (\Illuminate\Http\Request $request) {
    try {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:User,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // username otomatik üret
        $username = explode('@', $request->email)[0] . rand(1000,9999);

        \App\Models\User::create([
            'fullName' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
            'username' => $username,
            'roleId' => 1
        ]);

        return redirect()->route('login')->with('success', 'Başarıyla kayıt oldunuz. Giriş yapabilirsiniz.');
    } catch (\Exception $e) {
        return redirect()->back()->withErrors(['register_error' => 'Kayıt işlemi başarısız: ' . $e->getMessage()])->withInput();
    }
});

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $user = \App\Models\User::where('email', $request->email)->first();
    if ($user && $user->password === $request->password) {
        // Giriş başarılı, kullanıcıyı oturumda tut
        auth()->login($user);
        return redirect()->route('home')->with('success', 'Hoşgeldiniz, ' . $user->fullName . '!');
    } else {
        return redirect()->back()->withErrors(['login_error' => 'E-posta veya şifre hatalı'])->withInput();
    }
});

Route::post('/logout', function () {
    auth()->logout();
    return redirect()->route('login');
})->name('logout');
