<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[HomeController::class,'index']);

 Route::get('/home',[HomeController::class,'redirect']);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::user()->usertype=='0') {
            return view('user.home');
        }
        else{
            return view('admin.home');
        }
    })->name('dashboard');
});
RouteServiceProvider::HOME;

Route::get('/add_doctor_view',[AdminController::class,'addview']);

Route::post('/upload_doctor',[AdminController::class,'upload']);
Route::get('show_doctors',[AdminController::class,'index'])->name('show_doctors');
Route::get('doctor/edit/{id}',[AdminController::class,'edit'])->name('doctor.edit');
Route::put('doctor/update/{id}', [AdminController::class,'update'])->name('doctor.update'); 
Route::get('show_delete_doctors',[AdminController::class,'showDeleteDoctors']);
Route::get('doctors/restore/{id}',[AdminController::class,'restore'])->name('doctor.restore');
Route::delete('doctors/delete/{id}',[AdminController::class,'forsDelete'])->name('doctor.delete');



Route::delete('doctor/restore/{id}',[AdminController::class,'delete'])->name('doctor.destroy');
