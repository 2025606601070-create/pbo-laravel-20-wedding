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
 Route::get('/reports',[OrganizerController::class,'reports'])->name('reports');
 Route::post('/tasks/{task}/complete',[OrganizerController::class,'completeTask'])->name('tasks.complete');

 // Route khusus user / konsumen
 Route::get('/my/packages',[OrganizerController::class,'userPackages'])->name('user.packages');
 Route::get('/my/vendors',[OrganizerController::class,'userVendors'])->name('user.vendors');
 Route::get('/my/payments',[OrganizerController::class,'userPayments'])->name('user.payments');
 Route::post('/my/payments',[OrganizerController::class,'submitPayment'])->name('user.payments.submit');

 Route::middleware('admin')->group(function(){
  Route::get('/manage/{entity}',[OrganizerController::class,'index'])->name('manage.index');
  Route::get('/manage/{entity}/{id}/edit',[OrganizerController::class,'edit'])->name('manage.edit');
  Route::put('/manage/{entity}/{id}',[OrganizerController::class,'update'])->name('manage.update');
  Route::post('/manage/{entity}',[OrganizerController::class,'store'])->name('manage.store');
  Route::delete('/manage/{entity}/{id}',[OrganizerController::class,'destroy'])->name('manage.destroy');
 });
});