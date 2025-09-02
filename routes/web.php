
<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Models\Product;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::middleware('role:Super-Admin')->group(function () {
              Route::resource('users', UserController::class)->except(['create', 'show']);
       });
       Route::group(['middleware' => ['role:Super-Admin|seller']], function () {
              Route::resource('products', ProductController::class)->except(['create', 'show']);
       });
       Route::group(['middleware' => ['role:Super-Admin|seller']], function () {
              Route::resource('product-categories', ProductCategoryController::class)->except(['create', 'show']);
       });
    Route::get('/home', [HomeController::class, 'index']);
});


     