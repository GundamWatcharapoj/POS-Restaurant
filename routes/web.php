<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrderController;

// ------------------ หน้าแรก ------------------
Route::get('/', function () {
    return view('welcome');
})->name('welcome'); // หน้าแรก

// ------------------ ระบบสมัคร / ล็อกอิน ------------------
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/main', [AuthController::class, 'main'])->name('main');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ------------------ Product ------------------
// ต้องล็อกอินก่อนถึงจะเข้าได้
Route::middleware('auth')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    // เพิ่ม Route สำหรับแก้ไขสินค้า
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

    Route::get('/order', [AuthController::class, 'order'])->name('order');
    Route::get('/registermember', [AuthController::class, 'registerMember'])->name('registermember');
    // ------------------ Member ------------------
    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');

    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');


    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/history/member/{member}', [OrderController::class, 'historyByMember'])->name('orders.history.member');


    Route::get('/reports', [OrderController::class, 'report'])->name('reports.index');
});


