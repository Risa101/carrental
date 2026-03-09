<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

// Public Controllers
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\LicenseController;

// Admin Controllers
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminRegisterController;
use App\Http\Controllers\AdminCarController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\ReportsController;

/*PUBLIC PAGES*/
Route::get('/',        [PublicController::class, 'home'])->name('home');
Route::get('/fleet',   [PublicController::class, 'fleet'])->name('fleet');
Route::get('/promo',   [PublicController::class, 'promo'])->name('promo');

// Reviews (User)
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

/*BOOKINGS (USER)*/
Route::get ('/reserve',       [BookingController::class, 'reserve'])->name('reserve');
Route::post('/bookings',      [BookingController::class, 'store'])->name('bookings.store');
Route::get ('/bookings/{id}', [BookingController::class, 'confirmation'])
    ->whereNumber('id')->name('booking.confirmation');

Route::get('/my-bookings',    [BookingController::class, 'index'])->name('bookings.index');
Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel'])
    ->whereNumber('id')->name('bookings.cancel');

// ตรวจโปรโมชัน (AJAX)
Route::get('/api/promo/check', [BookingController::class, 'promoCheck'])->name('promo.check');

/*PAYMENTS*/
Route::post('/payments/charge', [PaymentController::class, 'charge'])->name('payments.charge');

/*AUTH (USER)*/
Route::get ('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

Route::get ('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.post');

/*PROFILE (USER)*/
Route::get ('/profile',        [ProfileController::class, 'show'])->name('profile');
Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

/*DRIVER LICENSE (AJAX)*/
Route::post('/license/upload', [LicenseController::class, 'upload'])->name('license.upload');
Route::delete('/profile/license/{id}', [LicenseController::class, 'destroy'])
    ->whereNumber('id')->name('profile.license.delete');

/*ADMIN*/
Route::prefix('admin')
    ->middleware('admin.auth')
    ->name('admin.')
    ->group(function () {

    // redirect /admin -> /admin/dashboard
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');

    // Dashboard + data
    Route::get('/dashboard',      [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/data', [AdminController::class, 'dashboardData'])->name('dashboard.data');

    // Customers
    Route::get('/customers',      [AdminController::class, 'customers'])->name('customers');
    Route::get('/customers/{id}', [AdminController::class, 'showCustomer'])
        ->whereNumber('id')->name('customers.show');

    // Reports
    Route::get('/reports',      [ReportsController::class, 'index'])->name('reports');
    Route::get('/reports/data', [ReportsController::class, 'data'])->name('reports.data');

    // Options CRUD
    Route::resource('options', OptionController::class);

    // Cars
    Route::get ('/cars',             [AdminCarController::class, 'index'])->name('cars');
    Route::post('/cars/save',        [AdminCarController::class, 'save'])->name('cars.save');
    Route::post('/cars/delete/{id}', [AdminCarController::class, 'delete'])
        ->whereNumber('id')->name('cars.delete');

    // Promotions
    Route::get   ('/promotions',       [AdminController::class, 'promotions'])->name('promotions');
    Route::view  ('/promotions/add',   'admin.add_promo')->name('promotions.add');
    Route::post  ('/promotions/store', [AdminController::class, 'promoStore'])->name('promotions.store');
    Route::post  ('/promotions/save',  [AdminController::class, 'promoSave'])->name('promotions.save');
    Route::delete('/promotions/{id}',  [AdminController::class, 'promoDelete'])
        ->whereNumber('id')->name('promotions.delete');

    // Bookings (Admin)
    Route::get ('/bookings',                 [AdminBookingController::class, 'index'])->name('bookings');
    Route::post('/bookings/{id}/status',     [AdminBookingController::class, 'updateStatus'])
        ->whereNumber('id')->name('bookings.status');
    Route::post('/bookings/bulk/status',     [AdminBookingController::class, 'bulkStatus'])->name('bookings.bulk');

 
    Route::get('/bookings/{id}/json', [AdminBookingController::class,'show'])
        ->whereNumber('id')->name('bookings.show');

  
    Route::delete('/reviews/{id}', function ($id) {
        DB::table('reviews')->where('id', (int)$id)->delete();
        return back()->with('ok', 'ลบรีวิวเรียบร้อยแล้ว');
    })->whereNumber('id')->name('reviews.delete');
});

/*ADMIN LOGOUT*/
Route::get('/admin/logout', function () {
    session()->forget(['admin_id','admin_name','admin_role']);
    return redirect()->route('login');
})->name('admin.logout');

/*FALLBACK (404 → HOME)*/
Route::fallback(fn () => redirect()->route('home'));
