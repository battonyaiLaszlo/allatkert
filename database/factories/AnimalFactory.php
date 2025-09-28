<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enclosure;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Animal>
 */
class AnimalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $predators = [
            'Lion', 'Tiger', 'Cheetah', 'Wolf', 'Eagle', 'Shark', 'Crocodile', 'Alligator', 'Hyena', 'Falcon'
        ];
        $herbivores = [
            'Elephant', 'Giraffe', 'Zebra', 'Deer', 'Horse', 'Cow', 'Sheep', 'Goat', 'Panda', 'Koala'
        ];
        $species = array_merge($predators, $herbivores);
        $animal = fake() -> randomElement($species);
        return [
            'name' => fake() -> word(),
            'species' => $animal,
            'is_predator' => in_array($animal, $predators),
            'born_at' => fake() -> dateTime(),
        ];
    }
}
