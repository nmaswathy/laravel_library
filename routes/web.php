<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;
Route::get('/', function () {
    return view('welcome');
})->name('home');
// user Registration 
Route::get('/inex', [UserController::class, 'index'])->name('index'); 
Route::get('/login', [UserController::class, 'logfun'])->name('loginform'); 
Route::get('/register', [UserController::class, 'regfun'])->name('regform');
Route::post('/register',[UserController::class,'adduser'])->name('add.user');   
Route::get('/view-users', [UserController::class, 'viewusers'])->name('view.users');
Route::get('/edituser/{id}', [UserController::class, 'edit'])->name('edituser');
Route::put('/updateuser/{id}', [UserController::class, 'update'])->name('updateuser');
Route::get('/delete-user/{id}', [UserController::class, 'deleteuser'])->name('deleteuser');

// Book
Route::get('/book', [BookController::class, 'book'])->name('book');
Route::post('/addbook',[BookController::class,'addbook'])->name('add.book');
Route::get('/bookview',[BookController::class,'bookview'])->name('bookview');
Route::put('/bookedit',[BookController::class,'bookedit'])->name('bookedit');
Route::get('/bookdelete/{id}',[BookController::class,'bookdelete'])->name('bookdelete');

Route::get('/Dashboard', [UserController::class, 'dashboard'])->name('dashboard'); 

