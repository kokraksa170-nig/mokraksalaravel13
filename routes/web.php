<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('h', function () {
    return view('home');
});

Route::get('/listproduct/list', function () {
    return view('product');
});

Route::get('/category/add', function () {
    return view('category.add_category');
});

Route::get('/category/list', function () {
    return view('category.list_category');
});

Route::get('/customer/contact',[CustomerController::class, 'contact']);
Route::get('/customer/about',[CustomerController::class, 'about']);
Route::get('/customer/add',[CustomerController::class, 'store']);
Route::get('/customer/list',[CustomerController::class, 'show']);
Route::get('/',[StudentController::class, 'displaystudent']);
Route::get('/student/{studentid}',[StudentController::class, 'getstudentbyid']);
Route::get('/',[ProductController::class, 'displayproduct']);
Route::get('/student/{studentid}',[ProductController::class, 'getproductbyid']);  