<?php

use App\Http\Controllers\BuyerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MainPagesController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainPagesController::class, 'home'])->name('home');
Route::get('/about', [MainPagesController::class, 'about'])->name('about');
Route::get('/services', [MainPagesController::class, 'services'])->name('services');
Route::get('/contact', [MainPagesController::class, 'contact'])->name('contact');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    // مسارات الفئات الشاملة
    Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);
});


Route::middleware(['auth', 'role:supplier'])
    ->prefix('supplier')
    ->name('supplier.')
    ->controller(SupplierController::class)
    ->group(function () {

        Route::get('/dashboard', 'dashboard')->name('dashboard');

        Route::get('/rfqs', 'rfqsIndex')->name('rfqs.index');
        Route::get('/rfqs/{rfq}', 'rfqsShow')->name('rfqs.show');
        Route::post('/rfqs/{rfq}/quote', 'submitQuote')->name('rfqs.quote');

        Route::get('/contracts', 'contractsIndex')->name('contracts.index');
        Route::post('/contracts/{contract}/sign', 'signContract')->name('contracts.sign');

        Route::get('/profile', 'profileEdit')->name('profile.edit');
        Route::post('/profile/company', 'updateCompany')->name('profile.company');
        Route::post('/profile/account', 'updateAccount')->name('profile.account');
        Route::post('/profile/documents/{docKey}', 'uploadDocument')->name('profile.documents.upload');

        // مسار الأحداث والفعاليات الجديد المضاف للوحة التحكم
        Route::get('/events', 'eventsIndex')->name('events.index');
    });


Route::middleware(['auth', 'role:buyer'])
    ->prefix('buyer')
    ->name('buyer.')
    ->controller(BuyerController::class)
    ->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/requests', 'requestsIndex')->name('requests.index');
        Route::get('/contracts', 'contractsIndex')->name('contracts.index');
        Route::get('/profile', 'profileEdit')->name('profile.edit');
    });


require __DIR__.'/settings.php';
