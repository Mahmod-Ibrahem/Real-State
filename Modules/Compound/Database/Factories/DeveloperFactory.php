<?php

namespace Modules\Compound\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Compound\Models\Developer;

/** @extends Factory<Developer> */
class DeveloperFactory extends Factory
{
    protected $model = Developer::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->company() . ' Developments',
            'description' => $this->faker->paragraph(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(fn (Developer $developer) => $developer->logo ??= asset('assets/images/property/1.jpg'));
    }
}
