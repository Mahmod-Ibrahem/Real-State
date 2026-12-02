<?php

namespace Modules\Compound\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Compound\Models\Compound;
use Modules\Compound\Models\Developer;
use Modules\Location\Models\Area;

/** @extends Factory<Compound> */
class CompoundFactory extends Factory
{
    protected $model = Compound::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->city() . ' Heights',
            'description' => '<p>' . $this->faker->paragraph() . '</p>',
            'developer_id' => Developer::factory(),
            'area_id' => Area::factory(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(fn (Compound $compound) => $compound->image ??= asset('assets/images/property/1.jpg'));
    }

    public function in(Area $area): static
    {
        return $this->state(['area_id' => $area->id]);
    }
}
