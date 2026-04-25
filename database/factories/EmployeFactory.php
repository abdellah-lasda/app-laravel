<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use function Symfony\Component\Clock\now;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employe>
 */
class EmployeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "matricule"=> $this->faker->unique()->bothify("EMP###"),
            "cin"=>$this->faker->unique()->bothify("??#####"),
            "nom"=>$this->faker->firstName(),
            "prenom"=>$this->faker->lastName(),
            "email"=>$this->faker->unique()->email(),
            "date_embauche"=>$this->faker->dateTimeBetween("2020/01/01","now"),
            "salaire"=>$this->faker->randomFloat(2,3000,12000.90)
        ];
    }
}
