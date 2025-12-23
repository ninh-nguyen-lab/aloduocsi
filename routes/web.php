<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CreatingController;
use App\Http\Controllers\Admin\DetailController;
use App\Http\Controllers\Admin\EditingController;
use App\Http\Controllers\Admin\ListingController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SickController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::controller(AdminController::class)->group(function () {
    Route::get('/admin', 'index');
    Route::get('/admin/login', 'index');
    Route::post('/admin/login', 'login')->name('admin.login');
});

Route::middleware(['admin'])->group(function () {
    Route::prefix('admin')->group(function() {
        Route::controller(AdminController::class)->group(function () {
            Route::get('/dashboard', 'dashboard')->name('admin.dashboard');
            Route::get('/logout', 'logout')->name('admin.logout');
        });
        Route::controller(DetailController::class)->group(function () {
            Route::get('/detail/{model}/{id}', 'index')->name('detail.index');
        });
        Route::controller(ListingController::class)->group(function () {
            Route::get('/listing/{model}', 'index')->name('listing.index');
            Route::post('/listing/{model}', 'index')->name('listing.index');
        });
        Route::controller(CreatingController::class)->group(function () {
            Route::get('/creating/{model}', 'create')->name('creating.create');
            Route::post('/creating/{model}', 'store')->name('creating.store');
        });
        Route::controller(EditingController::class)->group(function () {
            Route::get('/editing/{model}/{id}', 'edit')->name('editing.edit');
            Route::post('/editing/{model}/{id}', 'update')->name('editing.update');
            Route::get('/changeStatus/{model}', 'changeStatus')->name('editing.changeStatus');
            Route::delete('/deleting/{model}/{id}', 'destroy')->name('deleting.destroy');
        });
    });
});

Route::get('/', [MainController::class, 'index']);
Route::get('/don-thuoc', [MainController::class, 'prescription']);
# Menu benh
Route::get('/benh', [SickController::class, 'index']);
Route::get('/benh/{id}-{slug}.html', [SickController::class, 'sickDetail']);
# Menu Bai viet
Route::get('/bai-viet', [BlogController::class, 'index']);
Route::get('/bai-viet/{id}-{slug}.html', [BlogController::class, 'blogDetail']);
Route::get('/bai-viet/{slug}', [BlogController::class, 'blogList']);
Route::get('/bai-viet/{parent_slug}/{slug}', [BlogController::class, 'blogList']);
// Menu cua hang
Route::get('/he-thong-cua-hang', [StoreController::class, 'index']);
Route::get('/he-thong-cua-hang/{slug}', [StoreController::class, 'storeDetail']);
# Menu Thuoc
Route::get('/tra-cuu-duoc-chat', [MedicineController::class, 'substance']);
Route::get('/tra-cuu-duoc-chat/{slug}', [MedicineController::class, 'substanceDetail']);
Route::get('/tra-cuu-duoc-lieu', [MedicineController::class, 'medicine']);
Route::get('/tra-cuu-duoc-lieu/{slug}', [MedicineController::class, 'medicineDetail']);
# Menu gio hang
Route::post('add-cart', [CartController::class, 'index']);
Route::get('/gio-hang', [CartController::class, 'show']);
Route::get('/gio-hang/delete/{id}', [CartController::class, 'remove']);
Route::get('/thanh-toan', [CartController::class, 'payment']);
Route::post('thanh-toan', [CartController::class, 'addCart']);

Route::post('get-states-by-country', [CartController::class, 'getState']);
Route::post('get-cities-by-state', [CartController::class, 'getCity']);
# Menu tai lieu
Route::get('/tai-lieu/{slug}', [DocumentController::class, 'index']);
# Menu san san pham
Route::get('{category_parent}', [CategoryController::class, 'categoryMain']);
Route::get('{category_parent}/{id}-{slug}.html', [ProductController::class, 'index']);
Route::get('{category_parent}/{slug}', [CategoryController::class, 'index']);

Route::post('/services/load-product', [CategoryController::class, 'loadProduct']);
