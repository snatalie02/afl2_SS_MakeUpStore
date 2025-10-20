<?php
// run : php artisan db:seed
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

// Seeder : Executes the factory to fill the migration table.
class ProductSeeder extends Seeder
{
    // run the php artisan db: seed automatically calss the run method internally 
    //  void return nothing bcs run only inserting data not returning values
    public function run(): void
    {
        // create 150 dummy products
        Product::factory()->count(150)->create();

        /*  Product::factory() :
            1. Laravel goes to Product model.
            2. Sees it use HasFactory;.
            3. Finds its linked ProductFactory.
            count(150)->create() :
            4. Generates 150 fake Product records.
            5. Inserts them into the database. 
        */
    }
}

