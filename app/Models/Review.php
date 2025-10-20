<?php

namespace App\Models;

// HasFactory digunakan untuk menghubungkan model dengan file factory agar bisa membuat data dummy secara otomatis
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['product_name', 'user_name', 'rating', 'comment'];

    public static function allData()
    {
        return self::all();
    }
}
