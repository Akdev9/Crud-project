<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});



Route::group([
    "middleware"=>["guest"]
], function(){
    // register
Route::match(["get","post"], "register", [AuthController::Class, "register"])->name("register");

// login
Route::match(["get","post"], "login", [AuthController::Class, "login"])->name("login");

});


Route::group([
    "middleware"=>["auth"]
], function(){
        
    
    // dashoard  
    Route::get("dashboard", [AuthController::Class, "dashboard"])->name("dashboard");

// profile
    Route::match(["get","post"], "profile", [AuthController::Class, "profile"])->name("profile");

// logout
    Route::get("logout", [AuthController::Class, "logout"])->name("logout");
});


Route::get("products" , [ProductController::class, "index"])->name("products.index");
Route::get("products/create" , [ProductController::class, "create"])->name("products.create");
Route::get("products/{product}/edit" , [ProductController::class, "edit"])->name("products.edit");
Route::post("products" , [ProductController::class, "store"])->name("products.store");
Route::put("products/{products}" , [ProductController::class, "update"])->name("products.update");
Route::delete("products/{products}" , [ProductController::class, "destroy"])->name("products.destroy");