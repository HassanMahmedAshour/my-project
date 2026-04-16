<?php

use App\Http\Controllers\DashController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

////dashboard
//signin
Route::get('/signin', [DashController::class, 'signin'])->name('signin');
Route::post('/signin', [DashController::class, 'store']);
//dashboard
Route::get('/dashboard', [DashController::class, 'dashboard'])->name('dashboard');
//signup
// Route::get('/signup', [DashController::class, 'signup'])->name('signup');
//table
Route::get('/table', [DashController::class, 'table'])->name('table');
//create
Route::get('/table/create', [DashController::class, 'create'])->name('create');
//add
Route::post('/table/add', [DashController::class, 'add'])->name('add');
//edit
Route::get('/table/{id}/edit', [DashController::class, 'edit'])->name('edit');
//update
Route::put('/table/{id}', [DashController::class, 'update'])->name('update');
//delete
Route::delete('/table/{id}', [DashController::class, 'delete'])->name('delete');
//users
Route::get('/users' , [DashController::class , "users"])->name('users');
//createadmin
Route::get('/users/create', [DashController::class, 'createadmin'])->name('createadmin');
//addadmin
Route::post('/users/add', [DashController::class, 'addadmin'])->name('addadmin');
//editadmin
Route::get('/users/{id}/edit', [DashController::class, 'editadmin'])->name('editadmin');
//updataadmin
Route::put('/users/{id}', [DashController::class, 'updateadmin'])->name('updateadmin');
//deleteadmin
Route::delete('/users/{id}', [DashController::class, 'deleteadmin'])->name('deleteadmin');
//profile
Route::get('/profile', [DashController::class, 'profile'])->name('profile');
//logout
Route::get('/logout' , [DashController::class , "logout"])->name('logout');

///E-commerc
//login
Route::get('/login', function () {
    return view('login');})->name('login');
//loginpost
Route::post('/login', [ProController::class, 'loginPost'])->name('loginPost');
//index
Route::get('/index' , [ProController::class , 'index'])->name('index');
//shop
Route::get('/shop' , [ProController::class , 'shop'])->name('shop');
//single
Route::get('/single/{id?}' , [ProController::class , 'single'])->name('single');
//addToCart
Route::get('/addtocart/{id?}' , [ProController::class , 'addToCart'])->name('addToCart');
//cart
Route::get('/remove/{id?}' , [ProController::class , 'remove'])->name('remove');

Route::get('/cart/{id?}' , [ProController::class , 'cart'])->name('cart');
//delete
Route::delete('/cart/{id?}', [DashController::class, 'delete'])->name('delete');
//cheackout
Route::get('/cheackout' , [ProController::class , 'cheackout'])->name('cheackout');
//contact
Route::get('/contact' , [ProController::class , 'contact'])->name('contact');
//bestseller
Route::get('/bestseller' , [ProController::class , 'bestseller'])->name('bestseller');
//
?>
