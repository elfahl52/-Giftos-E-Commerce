<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $latestProducts = \App\Models\Product::with('category')->latest()->take(8)->get();
    return view('home.index', compact('latestProducts'));
})->name('home');

Route::get('/products', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Product::with('category')->latest();

    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    if ($request->filled('search')) {
        $query->where('product_name', 'like', '%' . $request->search . '%');
    }

    $products   = $query->paginate(12);
    $categories = \App\Models\Category::all();

    return view('front.index', compact('products', 'categories'));
})->name('products.index');

Route::get('/products/{id}', function ($id) {
    $product = \App\Models\Product::with('category')->findOrFail($id);

    $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
                                          ->where('id', '!=', $product->id)
                                          ->latest()
                                          ->take(4)
                                          ->get();

    $userReviewed = false;
    if (auth()->check()) {
        $userReviewed = \App\Models\Review::where('user_id', auth()->id())
                                          ->where('product_id', $product->id)
                                          ->exists();
    }

    return view('front.show', compact('product', 'relatedProducts', 'userReviewed'));
})->name('products.show');

Route::get('/user/home', function () {
    return view('user.home');
})->middleware(['auth'])->name('user.home');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [\App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');

Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [\App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [\App\Http\Controllers\OrderController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');

    Route::post('/reviews/{product}', [\App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [\App\Http\Controllers\ReviewController::class, 'destroy'])->name('reviews.destroy');
Route::get('/payment/success', [\App\Http\Controllers\OrderController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/payment/cancel', [\App\Http\Controllers\OrderController::class, 'paymentCancel'])->name('payment.cancel');
});

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

        // Category Routes
        Route::get('/view_category', [AdminController::class, 'index'])->name('view_category');
        Route::get('/add_category', [AdminController::class, 'add_category'])->name('add_category');
        Route::post('/insert_category', [AdminController::class, 'insert_category'])->name('insert_category');
        Route::get('/edit_category/{id}', [AdminController::class, 'edit_category'])->name('edit_category');
        Route::post('/update_category/{id}', [AdminController::class, 'update_category'])->name('update_category');
        Route::delete('/delete_category/{id}', [AdminController::class, 'delete_category'])->name('delete_category');

        // Product Routes
        Route::get('/view_product', [ProductController::class, 'index'])->name('view_product');
        Route::get('/add_product', [ProductController::class, 'add_product'])->name('add_product');
        Route::post('/insert_product', [ProductController::class, 'insert_product'])->name('insert_product');
        Route::get('/edit_product/{id}', [ProductController::class, 'edit_product'])->name('edit_product');
        Route::post('/update_product/{id}', [ProductController::class, 'update_product'])->name('update_product');
        Route::delete('/delete_product/{id}', [ProductController::class, 'delete_product'])->name('delete_product');

        Route::get('/view_orders', [AdminController::class, 'view_orders'])->name('view_orders');
        Route::post('/update_order_status/{id}', [AdminController::class, 'update_order_status'])->name('update_order_status');

        Route::get('/view_users', [AdminController::class, 'view_users'])->name('view_users');
        Route::post('/update_user_role/{id}', [AdminController::class, 'update_user_role'])->name('update_user_role');
        Route::delete('/delete_user/{id}', [AdminController::class, 'delete_user'])->name('delete_user');

        Route::get('/view_reviews', [\App\Http\Controllers\ReviewController::class, 'adminIndex'])->name('view_reviews');
        Route::post('/toggle_review/{id}', [\App\Http\Controllers\ReviewController::class, 'toggleApproval'])->name('toggle_review');
        Route::delete('/delete_review/{id}', [\App\Http\Controllers\ReviewController::class, 'adminDelete'])->name('delete_review');
    });
