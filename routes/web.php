<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SinhVienController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EnrollmentController;

// BÀI 1: SINH VIÊN
Route::get('/sinh-vien', [SinhVienController::class, 'index'])->name('sinh_vien.index');
Route::post('/sinh-vien', [SinhVienController::class, 'store'])->name('sinh_vien.store');

// Trang danh sách (bao gồm cả form thêm mới trên cùng một trang theo ảnh của bạn)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// Sửa và Cập nhật
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

// Xóa
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
// BÀI 3: MÔN HỌC & ĐĂNG KÝ
Route::get('/enrollment', [EnrollmentController::class, 'index'])->name('enrollments.index');
Route::post('/enrollment/add-course', [EnrollmentController::class, 'storeCourse'])->name('courses.store');
Route::post('/enrollment/register', [EnrollmentController::class, 'register'])->name('enrollments.register');

use App\Http\Controllers\OrderController;

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

use App\Http\Controllers\BookingController;

Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::delete('/bookings/{id}', [BookingController::class, 'cancel'])->name('bookings.cancel');