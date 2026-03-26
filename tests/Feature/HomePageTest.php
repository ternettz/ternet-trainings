<?php

use App\Models\Training;
use App\Models\TrainingCategory;

test('home page displays hero and active trainings only', function () {
    $activeCategory = TrainingCategory::create([
        'name' => 'Technology',
        'slug' => 'technology',
        'description' => 'Technology trainings',
        'status' => 'active',
    ]);

    $inactiveCategory = TrainingCategory::create([
        'name' => 'Archived',
        'slug' => 'archived',
        'description' => 'Archived trainings',
        'status' => 'not_active',
    ]);

    Training::create([
        'training_category_id' => $activeCategory->id,
        'name' => 'Active Laravel Training',
        'start_date' => '2026-07-01',
        'end_date' => '2026-07-03',
        'description' => 'Learn Laravel.',
        'status' => 'active',
    ]);

    Training::create([
        'training_category_id' => $activeCategory->id,
        'name' => 'Draft Training',
        'start_date' => '2026-07-10',
        'end_date' => '2026-07-11',
        'description' => 'Draft only.',
        'status' => 'draft',
    ]);

    Training::create([
        'training_category_id' => $inactiveCategory->id,
        'name' => 'Inactive Category Training',
        'start_date' => '2026-08-01',
        'end_date' => '2026-08-03',
        'description' => 'Should not show.',
        'status' => 'active',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Training Management Portal')
        ->assertSee('Active Laravel Training')
        ->assertSee('Technology')
        ->assertDontSee('Draft Training')
        ->assertDontSee('Inactive Category Training');
});

test('home page filters trainings by selected category', function () {
    $technology = TrainingCategory::create([
        'name' => 'Technology',
        'slug' => 'technology',
        'description' => 'Technology trainings',
        'status' => 'active',
    ]);

    $management = TrainingCategory::create([
        'name' => 'Management',
        'slug' => 'management',
        'description' => 'Management trainings',
        'status' => 'active',
    ]);

    Training::create([
        'training_category_id' => $technology->id,
        'name' => 'Laravel Fundamentals',
        'start_date' => '2026-07-01',
        'end_date' => '2026-07-04',
        'description' => 'Tech training.',
        'status' => 'active',
    ]);

    Training::create([
        'training_category_id' => $management->id,
        'name' => 'Leadership Essentials',
        'start_date' => '2026-07-05',
        'end_date' => '2026-07-06',
        'description' => 'Management training.',
        'status' => 'active',
    ]);

    $this->get(route('home', ['category' => 'technology']))
        ->assertOk()
        ->assertSee('Technology Trainings')
        ->assertSee('Laravel Fundamentals')
        ->assertDontSee('Leadership Essentials');
});
