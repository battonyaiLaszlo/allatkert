<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Animal;
use App\Models\Enclosure;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Factories\EnclosureFactory;
use Database\Factories\EnclosureUserFactory;
use Database\Factories\AnimalFactory;
use Database\Factories\UserFactory;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $enclosures = Enclosure::factory(10) -> create();
        $animals = Animal::factory(50) -> create();
        $users = User::factory(10) -> create();

        $users -> each(function ($user) use ($enclosures) {
            $user -> enclosures() -> attach(
                $enclosures -> random(2) -> pluck('id') -> toArray()
            );
        });

        $enclosureByTypes = [
            'predator' => [],
            'non-predator' => []
        ];

        for ($i = 0; $i < $enclosures -> count(); $i++) {
            if ($i < $enclosures->count() / 2) array_push($enclosureByTypes['predator'], $enclosures[$i]);
            else array_push($enclosureByTypes['non-predator'], $enclosures[$i]);
        }

        $animals -> each(function ($animal) use ($enclosureByTypes) {
            if ($animal -> is_predator) $animal -> enclosure_id = collect($enclosureByTypes['predator']) -> random() -> id;
            else $animal -> enclosure_id = collect($enclosureByTypes['non-predator']) -> random() -> id;
            $animal -> save();
        });
    }
}
