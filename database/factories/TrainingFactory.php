<?php

namespace Database\Factories;

use App\Models\Training;
use App\Models\TrainingCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Training>
 */
class TrainingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Training>
     */
    protected $model = Training::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-6 months', '+6 months');
        $endDate = (clone $startDate)->modify('+'.mt_rand(1, 10).' days');
        $category = TrainingCategory::query()->inRandomOrder()->first() ?? TrainingCategory::factory()->create();
        $name = fake()->unique()->sentence(3);

        return [
            'training_category_id' => $category->id,
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'description' => fake()->paragraphs(mt_rand(2, 4), true),
            'status' => fake()->randomElement(['draft', 'active', 'completed', 'cancelled']),
        ];
    }
}
