<?php
// run : php artisan migrate, Laravel builds this SQL in your DB
// migration -> seeder -> look at model ->factory (called by seeder)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration : Defines what your table looks like.
return new class extends Migration
{
    public function up(): void // do this 
    {
        // schema : laravel's syntax to craeble,table,drop,etc 
        // create table named products
        // $table is a blueprint class has method definr column & types
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // unique id 1,2,...,150 (to know how much the data now, erros, etc)
            $table->string("name"); //varchar 
            $table->string("brand");
            $table->decimal("price", 8, 2); // 8 digit in total 2 after decimal point (999,999.99)
            $table->string("category");
            $table->timestamps();
        });
    }

    // run : php artisan migrate:rollback
    public function down(): void // reverse this / rollback changes
    {
        // remove the table if exist check if want to remove
        Schema::dropIfExists('products'); 
    }
};
