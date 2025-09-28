<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enclosure;
use App\Models\EnclosureUser;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class EnclosureUserFactory extends Factory
{
    protected $model = EnclosureUser::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'enclosure_id' => Enclosure::factory(),
            'user_id' => User::factory(),
        ];
    }
}
