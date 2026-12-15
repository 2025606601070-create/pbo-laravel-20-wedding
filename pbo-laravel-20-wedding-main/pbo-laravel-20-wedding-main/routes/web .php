<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganizerController;

Route::get('/', fn()=>redirect('/dashboard'));
Route::middleware('guest')->group(function(){
    Route::get('/login',[AuthController::class,'showLogin'])->name('login');
    Route::post('/login',[AuthController::class,'login']);
});
Route::middleware('auth')->group(function(){
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/dashboard',[OrganizerController::class,'dashboard'])->name('dashboard');

    // Menu khusus konsumen: hanya data yang boleh dilihat dan pembayaran miliknya.
    Route::middleware('user')->prefix('konsumen')->name('user.')->group(function(){
        Route::get('/packages',[OrganizerController::class,'userPackages'])->name('packages');
        Route::get('/vendors',[OrganizerController::class,'userVendors'])->name('vendors');
        Route::get('/payments',[OrganizerController::class,'userPayments'])->name('payments');
        Route::post('/payments',[OrganizerController::class,'submitPayment'])->name('payments.store');
    });

    // Seluruh fitur pengelolaan hanya untuk Admin.
    Route::middleware('admin')->group(function(){
        Route::get('/reports',[OrganizerController::class,'reports'])->name('reports');
        Route::post('/tasks/{task}/complete',[OrganizerController::class,'completeTask'])->name('tasks.complete');
        Route::get('/manage/{entity}',[OrganizerController::class,'index'])->name('manage.index');
        Route::get('/manage/{entity}/{id}/edit',[OrganizerController::class,'edit'])->name('manage.edit');
        Route::put('/manage/{entity}/{id}',[OrganizerController::class,'update'])->name('manage.update');
        Route::post('/manage/{entity}',[OrganizerController::class,'store'])->name('manage.store');
        Route::delete('/manage/{entity}/{id}',[OrganizerController::class,'destroy'])->name('manage.destroy');
    });
});
