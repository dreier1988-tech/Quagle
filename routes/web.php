<?php
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Http\Controllers\CartController;

Route::get('/', function () {

    $featuredProducts = Product::where('featured', true)->get();

    return view('home', compact('featuredProducts'));
});

Route::get('/product/{slug}', function ($slug) {

    $product = Product::where('slug', $slug)->firstOrFail();

    $relatedProducts = Product::where('category', $product->category)
        ->where('id', '!=', $product->id)
        ->take(4)
        ->get();

    return view('product', compact('product', 'relatedProducts'));

})->name('product.show');


// ---------------- CART ----------------

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::post('/cart/remove/{product}', [CartController::class, 'remove'])
    ->name('cart.remove');


