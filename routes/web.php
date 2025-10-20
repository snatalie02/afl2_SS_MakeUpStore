<?php

// routes (open the website) -> controller (called by route )-> model (called by controller, only the static alldata function)-> view  (called by controller)

// use : syntax to import a class or make the path shorter to call in the route bellow (just initialize first and just call HomeController::class no need the full path app/...)
use Illuminate\Support\Facades\Route; // laravel’s route class, which manages your web routes
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;

// Route : call the laravel's route class path above (No need ::class because build in laravel)
// (::) : call a static method (get) inside the route class (static bcs get registered globally, no need to new route (create new objct route everytime) )
// get : read and display page (HomeController,etc)
// [] : Php array
// /,/catalog,/reviews : what you search (http://afl2-ss.test/ , /catalog, /reviews)
// HomeController::class, etc : returns a string name full path of the controller class like above App/Http...
// 'homec',etc : the method called from the HomeController,etc class
Route::get('/', [HomeController::class, 'homec']); // go to HomeController 
Route::get('/catalog', [ProductController::class, 'catalogc']); // go to ProductController 
Route::get('/reviews', [ReviewController::class, 'reviewc']); // go to ReviewController 
