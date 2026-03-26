<?php

namespace Database\Factories;

use App\Models\Profession;
use App\Models\Trainer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trainer>
 */
class TrainerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Trainer>
     */
    protected $model = Trainer::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $profession = Profession::query()->inRandomOrder()->first() ?? Profession::factory()->create();

        return [
            'profession_id' => $profession->id,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}
