<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function catalogc() 
    {
        $products = Product::allData(); 
        // products : variable holds all the data (name,brand,price,category) 
        // Product::allData() : calling static method allData inside Product class
        return view('catalog', ['products' => $products]);
        // 'catalog' : go to file name catalog.blade.php 
        // [...] : an array of data that is being send
        // 'products' = the variable name in the Blade file (to like hold the key of all the data $products hold) to loop in the view
        // $products = the actual data fetched from the database (name : foundation, ysl, 700, base)
    }
}
