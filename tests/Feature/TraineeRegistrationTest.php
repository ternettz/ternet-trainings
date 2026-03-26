<?php

use App\Models\Profession;
use App\Models\Institution;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\Trainee;
use Illuminate\Support\Facades\Mail;

test('public training detail page shows registration form', function () {
    $profession = Profession::create([
        'name' => 'Engineer',
        'status' => 'active',
    ]);
    $institution = Institution::create([
        'name' => 'Acme Institute',
    ]);
    $category = TrainingCategory::create([
        'name' => 'Technology',
        'slug' => 'technology',
        'description' => 'Technology courses',
        'status' => 'active',
    ]);
    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Laravel Bootcamp',
        'start_date' => '2026-09-01',
        'end_date' => '2026-09-03',
        'description' => 'Deep dive into Laravel.',
        'status' => 'active',
    ]);

    $this->get(route('public-trainings.show', $training))
        ->assertOk()
        ->assertSee('Register For This Training')
        ->assertSee('Laravel Bootcamp')
        ->assertSee($profession->name)
        ->assertSee($institution->name)
        ->assertSee('Other');
});

test('trainee can register from public training detail page', function () {
    Mail::fake();

    $profession = Profession::create([
        'name' => 'Accountant',
        'status' => 'active',
    ]);
    $institution = Institution::create([
        'name' => 'Budget Office',
    ]);
    $category = TrainingCategory::create([
        'name' => 'Finance',
        'slug' => 'finance',
        'description' => 'Finance courses',
        'status' => 'active',
    ]);
    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Budget Mastery',
        'start_date' => '2026-10-01',
        'end_date' => '2026-10-05',
        'description' => 'Budget planning and control.',
        'status' => 'active',
    ]);

    $this->post(route('public-trainings.register', $training), [
        'name' => 'Public Trainee',
        'email' => 'public.trainee@example.com',
        'phone_number' => '0755001100',
        'profession_id' => $profession->id,
        'institution_id' => $institution->id,
    ])->assertRedirect(route('public-trainings.show', $training));

    $trainee = Trainee::where('email', 'public.trainee@example.com')->firstOrFail();

    expect($trainee->name)->toBe('Public Trainee');
    expect($trainee->phone_number)->toBe('0755001100');
    expect($trainee->institution_id)->toBe($institution->id);
    expect($training->fresh()->trainees->pluck('id')->all())->toContain($trainee->id);
});

test('trainee can register with a new institution from public training detail page', function () {
    Mail::fake();

    $profession = Profession::create([
        'name' => 'Planner',
        'status' => 'active',
    ]);
    $category = TrainingCategory::create([
        'name' => 'Planning',
        'slug' => 'planning',
        'description' => 'Planning courses',
        'status' => 'active',
    ]);
    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Strategic Planning',
        'start_date' => '2026-10-10',
        'end_date' => '2026-10-12',
        'description' => 'Planning workshop.',
        'status' => 'active',
    ]);

    $this->post(route('public-trainings.register', $training), [
        'name' => 'New Institution Trainee',
        'email' => 'new.institution@example.com',
        'phone_number' => '0755991100',
        'profession_id' => $profession->id,
        'institution_id' => 'other',
        'institution_name' => 'Future Academy',
    ])->assertRedirect(route('public-trainings.show', $training));

    $institution = Institution::where('name', 'Future Academy')->firstOrFail();
    $trainee = Trainee::where('email', 'new.institution@example.com')->firstOrFail();

    expect($trainee->institution_id)->toBe($institution->id);
});
