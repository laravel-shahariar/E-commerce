<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\load_website;
Route::get('/', [load_website::class, 'home']);
Route::get('/product/{product}', [load_website::class, 'product']);
Route::get('/cart', [load_website::class, 'cart'])->name('cart');
Route::get('/category/{category}', [load_website::class, 'category']);
Route::get('/checkout', [load_website::class, 'checkout']);
Route::get('/search', [load_website::class, 'search'])->name('search');



use Laravel\Socialite\Socialite;
Route::get('/google/login', function () {
    return Socialite::driver('google')->redirect();
})->name('google.auth');



use App\Models\User;
use Illuminate\Support\Facades\Auth;
Route::get('/google/callback', function () {
    $user = Socialite::driver('google')->user();

    // user detail 
    $aa = User::where('google_id', $user->id)->first();
    if($aa){
        Auth::login($aa);
        return redirect()->route('dashboard');
    }else{
        $new_user = User::create([
            'name' => $user->name,
            'email' => $user->email,
            'password' => bcrypt("kdalkiew;akd-3!!"),
            'google_id' => $user->id,
        ]);
        if($new_user) {
            Auth::login($new_user);
            return redirect()->route('dashboard');
        }else {
            return redirect()->route('login')->with('error', 'Something went wrong');
        }
    }
});



Route::middleware(["auth", "verified"])->group(function () {
    Route::get('/wishlist', [load_website::class, 'wishlist'])->name('wishlist');
    Route::get('/account', [load_website::class, 'account'])->name('account');
    Route::post('/account/add-address', [load_website::class, 'add_address'])->name('account.add-address');
    Route::post('/account/edit-address', [load_website::class, 'edit_address'])->name('account.edit-address');
    Route::post('/account/delete-address', [load_website::class, 'delete_address'])->name('account.delete-address');
    Route::post('/account/set-default-address', [load_website::class, 'set_default_address'])->name('account.default.address');
    Route::get('/orders', [load_website::class, 'orders']);
    Route::get('/order-confirm', [load_website::class, 'order_confirm'])->name('order.confirm');
    Route::post('/place-order', [load_website::class, 'place_order'])->name('place.order');

    Route::get('/dashboard', [DashboardController::class, "home"])->name('dashboard');

    Route::get("/dashboard/product", function () {
        return view("dashboard.product");
    })->name("dashboard.product");

    Route::get("/dashboard/product/add", [DashboardController::class, "productAdd"])->name("dashboard.product.add");
    Route::post("/dashboard/product/add", [DashboardController::class, "productStore"])->name("dashboard.product.store");

    Route::get("/dashboard/product/edit/{product}", [DashboardController::class, "productEdit"])->name("dashboard.product.edit");
    Route::match(["post", "put"], "/dashboard/product/edit/{product}", [DashboardController::class, "productUpdate"])->name("dashboard.product.update");

    Route::get("/dashboard/order", [DashboardController::class, "orders"])->name("dashboard.order");
    Route::get("/dashboard/order/details", [DashboardController::class, "orderDetail"])->name("dashboard.order.detail");
    Route::post("/dashboard/order/details/{order}/status", [DashboardController::class, "orderUpdateStatus"])->name("dashboard.order.status");

    Route::get("/dashboard/customer", function () {
        return view("dashboard.customer");
    })->name("dashboard.customer");
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
