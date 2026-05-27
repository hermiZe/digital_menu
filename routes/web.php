<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\RestaurantController;
use App\Http\Controllers\Owner\CategoryController;
use App\Http\Controllers\Owner\MenuItemController;
use App\Http\Controllers\Owner\QrController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    | Owner Dashboard
    */
    // Route::get('/owner/dashboard', [DashboardController::class, 'index'])
    //     ->name('owner.dashboard');


    /* Profile Routes*/
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', function () {
        return redirect('/');
    });
});
Route::middleware(['auth', 'owner'])->group(function () {
    Route::get('/owner/dashboard', [DashboardController::class, 'index'])
        ->name('owner.dashboard');

    Route::get('/owner/restaurant', [RestaurantController::class, 'index'])
        ->name('owner.restaurant.index');

    Route::get('/owner/restaurant/create', [RestaurantController::class, 'create'])
        ->name('owner.restaurant.create');

    Route::post('/owner/restaurant', [RestaurantController::class, 'store'])
        ->name('owner.restaurant.store');

    //EDIT ROUTE
    Route::get('/owner/restaurant/edit', [RestaurantController::class, 'edit'])
        ->name('owner.restaurant.edit');

    Route::put('/owner/restaurant/update', [RestaurantController::class, 'update'])
        ->name('owner.restaurant.update');

    //category route
    Route::get('/owner/categories', [CategoryController::class, 'index'])
        ->name('owner.category.index');

    Route::get('/owner/categories/create', [CategoryController::class, 'create'])
        ->name('owner.category.create');

    Route::post('/owner/categories', [CategoryController::class, 'store'])
        ->name('owner.category.store');

    //edit and delete category
    Route::get('/owner/categories/{id}/edit', [CategoryController::class, 'edit'])
        ->name('owner.category.edit');

    Route::put('/owner/categories/{id}', [CategoryController::class, 'update'])
        ->name('owner.category.update');

    Route::delete('/owner/categories/{id}', [CategoryController::class, 'destroy'])
        ->name('owner.category.destroy');
    //menuitem rooute

    Route::get('/owner/menu', [MenuItemController::class, 'index'])->name('owner.menu.index');

    Route::get('/owner/menu/create', [MenuItemController::class, 'create'])->name('owner.menu.create');

    Route::post('/owner/menu', [MenuItemController::class, 'store'])->name('owner.menu.store');
    Route::get('/owner/menu/{id}/edit', [MenuItemController::class, 'edit'])
        ->name('owner.menu.edit');

    Route::put('/owner/menu/{id}', [MenuItemController::class, 'update'])
        ->name('owner.menu.update');

    Route::delete('/owner/menu/{id}', [MenuItemController::class, 'destroy'])
        ->name('owner.menu.destroy');
    Route::patch('/owner/menu/{id}/toggle-availability', [MenuItemController::class, 'toggleAvailability'])
        ->name('owner.menu.toggle');

    // delete single image
    Route::delete('/owner/menu/image/{id}', [MenuItemController::class, 'deleteImage'])
        ->name('owner.menu.image.delete');
    //to display menu itmes

    //for QR page 
    Route::get('/owner/qr', [QrController::class, 'index'])
        ->name('owner.qr.index');
    Route::get('/download-qr/{id}', [QrController::class, 'download'])->name('qr.download');
});
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
});
Route::get('/restaurant/{slug}', [RestaurantController::class, 'show'])
    ->name('restaurant.public');

require __DIR__ . '/auth.php';
