<?php
//called by seeder
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


// Factory : Defines how to randomly generate fake data for each column.
class ProductFactory extends Factory
{
    // definition : required func in every factory
    public function definition(): array
    {
        return [
            // key : column names // value : fake data
            'name' => $this->faker->word(), // random word
            'brand' => $this->faker->company(), // random company name
            'price' => $this->faker->randomFloat(2, 10, 500), //2: number behind decimal, 10-500 range random number 
            'category' => $this->faker->randomElement(['Lipstick', 'Foundation', 'Mascara', 'Blush', 'Skincare']), // pick 1 random element from the given array
        ];
    }
}
