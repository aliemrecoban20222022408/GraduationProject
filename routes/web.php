<?php

use App\Http\Controllers\Admin\AdminCommentsController;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminUsersController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessagesController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/homepage');

Route::get('/firstpage', function () {
    return view('firstpage');
})->name('firstpage');

Route::get('/example', function () {
    return view('home.example');
})->name('example');

Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage');
Route::get('/search', [HomepageController::class, 'search'])->name('search');
Route::get('/about-us', [HomepageController::class, 'aboutUs'])->name('aboutus');
Route::get('/references', [HomepageController::class, 'references'])->name('references');
Route::get('/contact', [HomepageController::class, 'contact'])->name('contact');
Route::get('/faq', [FaqController::class, 'page'])->name('faq');
Route::get('/category/{category}', [HomepageController::class, 'category'])->name('category.show');
Route::get('/product/{product}', [HomepageController::class, 'show'])->name('product.show');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.show');
    Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('checkout.store');
    Route::get('/checkout/card', [OrderController::class, 'cardForm'])->name('checkout.card');
    Route::post('/checkout/card', [OrderController::class, 'placeOrderWithCard'])->name('checkout.card.store');
    Route::post('/product/{product}/comments', [HomepageController::class, 'storeComment'])->name('product.comments.store');
    Route::post('/contact/messages', [HomepageController::class, 'storeMessage'])->name('contact.messages.store');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'loginForm')->name('login');
    Route::post('/login', 'login')->name('login.post');
    Route::get('/register', 'registerForm')->name('register');
    Route::post('/register', 'register')->name('register.store');
    Route::post('/logout', 'logout')->name('logout');
    Route::get('/profile', 'profile')->middleware('auth')->name('profile');
});

// ****************  ADMIN ROUTES *************************
Route::prefix('/admin')->name('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminHomeController::class, 'index'])->name('.homepage');

    // Product Routes
    Route::prefix('product')->name('.product.')->controller(AdminProductController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{product}/edit', 'edit')->name('edit');
        Route::put('/{product}', 'update')->name('update');
        Route::get('/{product}', 'show')->name('show');
        Route::delete('/{product}', 'destroy')->name('destroy');
    });

    Route::prefix('settings')->name('.settings.')->controller(AdminSettingController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('/general', 'updateGeneral')->name('general');
        Route::patch('/smtp', 'updateSmtp')->name('smtp');
        Route::patch('/social', 'updateSocial')->name('social');
        Route::patch('/aboutus', 'updateAboutUs')->name('aboutus');
        Route::patch('/contact', 'updateContact')->name('contact');
        Route::patch('/references', 'updateReferences')->name('references');
    });

    Route::prefix('comments')->name('.comments.')->controller(AdminCommentsController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{comment}', 'show')->name('show');
        Route::patch('/{comment}', 'update')->name('update');
        Route::delete('/{comment}', 'destroy')->name('destroy');
    });

    Route::prefix('messages')->name('.messages.')->controller(ContactMessagesController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{message}/answer', 'answer')->name('answer');
        Route::get('/{message}', 'show')->name('show');
        Route::patch('/{message}', 'update')->name('update');
        Route::delete('/{message}', 'destroy')->name('destroy');
    });

    Route::prefix('orders')->name('.orders.')->controller(AdminOrderController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('/{order}/status', 'updateStatus')->name('status');
        Route::get('/{order}', 'show')->name('show');
    });

    Route::prefix('categories')->name('.categories.')->controller(CategoryController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{category}/edit', 'edit')->name('edit');
        Route::put('/{category}', 'update')->name('update');
        Route::get('/{category}', 'show')->name('show');
        Route::delete('/{category}', 'destroy')->name('destroy');
    });

    Route::prefix('users')->name('.users.')->controller(AdminUsersController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{user}', 'show')->name('show');
        Route::delete('/{user}', 'destroy')->name('destroy');
    });

    Route::prefix('faqs')->name('.faqs.')->controller(FaqController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{faq}/edit', 'edit')->name('edit');
        Route::put('/{faq}', 'update')->name('update');
        Route::get('/{faq}', 'show')->name('show');
        Route::delete('/{faq}', 'destroy')->name('destroy');
    });
});
