<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoicesAttachmentsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (){

    Route::get('/',[HomeController::class, 'home'])->name('home');
    Route::get('/dashboard',[HomeController::class, 'home'])->name('dashboard');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('sections',SectionController::class);

    Route::resource('products',ProductController::class);

    Route::get('view_file/{file_name}',[InvoicesAttachmentsController::class,'open_file'])->where('file_name', '.*');
    Route::get('download/{file_name}',[InvoicesAttachmentsController::class,'get_file'])->where('file_name', '.*');
    Route::post('delete_file',[InvoicesAttachmentsController::class,'delete_file'])->name('delete.file');
    Route::post('attachments/store',[InvoicesAttachmentsController::class,'store'])->name('attachment.store');


    Route::get('customers_report',[CustomerController::class,'customers_report'])->name('customers.report');
    Route::post('search_customers',[CustomerController::class,'search_customers'])->name('search.customers');

    Route::resource('roles',RoleController::class);
    Route::resource('users',UserController::class);

});

require __DIR__.'/auth.php';
require __DIR__.'/invoice.php';
