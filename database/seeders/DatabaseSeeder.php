<?php

namespace Database\Seeders;

use App\Models\Profession;
use App\Models\Institution;
use App\Models\Trainee;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Administrator',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );
        $this->call(InstitutionSeeder::class);


        if(!app()->environment('production'))
        {
            $users = User::factory(149)->create();
        $allUsers = User::query()->whereKeyNot($admin->id)->get();

        $professions = Profession::factory(120)->create();
        $categories = TrainingCategory::factory(120)->create();
        $institutions = Institution::query()->get();

        $trainers = collect(range(1, 120))->map(function () use ($professions) {
            $profession = $professions->random();

            return Trainer::factory()->create([
                'profession_id' => $profession->id,
            ]);
        });

        $trainees = collect(range(1, 120))->map(function () use ($professions, $institutions) {
            return Trainee::factory()->create([
                'profession_id' => $professions->random()->id,
                'institution_id' => $institutions->random()->id,
            ]);
        });

        $trainings = collect(range(1, 120))->map(function () use ($categories) {
            return Training::factory()->create([
                'training_category_id' => $categories->random()->id,
            ]);
        });

        $trainings->each(function (Training $training) use ($trainees, $trainers): void {
            $traineeIds = $trainees->random(mt_rand(5, 15))->pluck('id')->all();
            $trainerIds = $trainers->random(mt_rand(1, 4))->pluck('id')->all();

            $training->trainees()->syncWithoutDetaching($traineeIds);
            $training->trainers()->syncWithoutDetaching($trainerIds);
        });
        }
    }
}
