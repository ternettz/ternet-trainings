<?php

namespace Database\Factories;

use App\Models\Institution;
use App\Models\Profession;
use App\Models\Trainee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trainee>
 */
class TraineeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Trainee>
     */
    protected $model = Trainee::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $profession = Profession::query()->inRandomOrder()->first() ?? Profession::factory()->create();
        $institution = Institution::query()->inRandomOrder()->first() ?? Institution::factory()->create();

        return [
            'profession_id' => $profession->id,
            'institution_id' => $institution->id,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone_number' => fake()->unique()->numerify('07########'),
        ];
    }
}
