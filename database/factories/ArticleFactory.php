<?php

namespace Database\Factories;

use App\Models\Employe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        return [
            "designation"=>$this->faker->unique()->word(),
            "prix"=>$this->faker->randomFloat(2,1000,10000),
            "quantite"=>$this->faker->numberBetween(1,100)
        ];
    }
}
