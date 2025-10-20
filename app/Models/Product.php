<?php

//Model berfungsi untuk berinteraksi dengan database.
// Model berfungsi sebagai penghubung antara aplikasi dan database. Data diambil dari model, bukan langsung dari routing
namespace App\Models;


// Eloquent memudahkan developer agar tidak perlu menulis SQL manual (write : $products = Product::all() instead of fetch_assoc,SELECT * FROM products, etc)
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // PREPARING DATABASE
    // HasFactory digunakan untuk menghubungkan model dengan file factory agar bisa membuat data dummy secara otomatis
                    // From Seeders side : 
    use HasFactory; // seeder (Product::factory()->count(150)->create();)
                    // means : go to Product sees HasFactory automatically links it to factory 
                    // knowing that will make 150 fake datas
                    // This line makes Product::factory() in seeders possible


    protected $fillable = ['name', 'brand', 'price', 'category'];
    // protected : beacuse if private class model will not have $fillable
    // and when seeder called (Product::factory()->count(150)->create();) when create in the parent class model cannot access fillable == null 
    // tells laravel which columns (name, brand, price, category) are allowed to be mass-assigned when creating model 


    // WEB REQUEST
    // static : so that no need $p = new product() just call Product::allData() from the controller
    public static function allData()
    {
        return self::all(); 
        // self : this file -> product::all()
        // .all() : SELECT * FROM products : (built-in Eloquent ORM) Fetch all rows from the products table in your database

    }
}
