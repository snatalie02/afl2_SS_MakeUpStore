<?php
// Controller adalah class yang digunakan untuk menampung logic
namespace App\Http\Controllers;

// Semua controller sebaiknya extend class Controller agar mengikuti struktur standar Laravel
// If we don’t extend it, the controller would be just a plain PHP class not a Laravel controller
class HomeController extends Controller
{
    // public : func homeview can be called from anywhere ex : routes
    public function homec()
    {
        return view('home'); // go to home.blade.php
        // return : send this func back to routes 
        // view : laravel func loads .blade file from view 
        // 'home' : the name of the file 
    }
}
