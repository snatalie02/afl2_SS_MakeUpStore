<?php
// run : php artisan migrate, Laravel builds this SQL in your DB
// migration -> seeder -> look at model -> factory (called by seeder)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string("product_name");
            $table->string("user_name");
            $table->integer("rating"); // 
            $table->text("comment"); // 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
