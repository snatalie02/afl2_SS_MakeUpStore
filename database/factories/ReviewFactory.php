<?php
//called by seeder
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_name' => $this->faker->word(),
            'user_name' => $this->faker->firstName(), // 
            'rating' => $this->faker->numberBetween(1, 5), 
            'comment' => $this->faker->sentence(20), // 
        ];
    }
}
