<?php

use App\Models\Profession;
use App\Models\Institution;
use App\Models\Trainee;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\User;

test('admin can search trainings from the dashboard', function () {
    $admin = User::factory()->create();
    $category = TrainingCategory::create([
        'name' => 'Technology',
        'slug' => 'technology',
        'description' => 'Technology courses.',
        'status' => 'active',
    ]);

    Training::create([
        'training_category_id' => $category->id,
        'name' => 'Laravel Search',
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-03',
        'description' => 'Training about search.',
        'status' => 'active',
    ]);

    Training::create([
        'training_category_id' => $category->id,
        'name' => 'Finance Reporting',
        'start_date' => '2026-11-04',
        'end_date' => '2026-11-05',
        'description' => 'Another course.',
        'status' => 'draft',
    ]);

    $this->actingAs($admin)
        ->get(route('trainings.index', ['search' => 'Laravel']))
        ->assertOk()
        ->assertSee('Laravel Search')
        ->assertDontSee('Finance Reporting');
});

test('admin can search trainees from the dashboard', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Analyst',
        'status' => 'active',
    ]);
    $institution = Institution::create([
        'name' => 'Alpha Institute',
    ]);
    $otherInstitution = Institution::create([
        'name' => 'Beta Institute',
    ]);

    Trainee::create([
        'profession_id' => $profession->id,
        'institution_id' => $institution->id,
        'name' => 'Alice Trainee',
        'email' => 'alice@example.com',
        'phone_number' => '0711111111',
    ]);

    Trainee::create([
        'profession_id' => $profession->id,
        'institution_id' => $otherInstitution->id,
        'name' => 'Bob Trainee',
        'email' => 'bob@example.com',
        'phone_number' => '0722222222',
    ]);

    $this->actingAs($admin)
        ->get(route('trainees.index', ['search' => 'alice@example.com']))
        ->assertOk()
        ->assertSee('Alice Trainee')
        ->assertDontSee('Bob Trainee');
});

test('admin can search institutions from the dashboard', function () {
    $admin = User::factory()->create();

    Institution::create([
        'name' => 'Omega College',
    ]);

    Institution::create([
        'name' => 'Delta Campus',
    ]);

    $this->actingAs($admin)
        ->get(route('institutions.index', ['search' => 'omega']))
        ->assertOk()
        ->assertSee('Omega College')
        ->assertDontSee('Delta Campus');
});

test('admin can search trainers from the dashboard', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Coach',
        'status' => 'active',
    ]);

    Trainer::create([
        'profession_id' => $profession->id,
        'name' => 'Trainer One',
        'email' => 'trainer.one@example.com',
    ]);

    Trainer::create([
        'profession_id' => $profession->id,
        'name' => 'Trainer Two',
        'email' => 'trainer.two@example.com',
    ]);

    $this->actingAs($admin)
        ->get(route('trainers.index', ['search' => 'trainer.one@example.com']))
        ->assertOk()
        ->assertSee('Trainer One')
        ->assertDontSee('Trainer Two');
});

test('admin can view trainings attended by a trainee', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Coordinator',
        'status' => 'active',
    ]);
    $category = TrainingCategory::create([
        'name' => 'Operations',
        'slug' => 'operations',
        'description' => 'Operations training.',
        'status' => 'active',
    ]);
    $trainee = Trainee::create([
        'profession_id' => $profession->id,
        'name' => 'Viewed Trainee',
        'email' => 'viewed@example.com',
        'phone_number' => '0733333333',
    ]);
    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Warehouse Safety',
        'start_date' => '2026-12-01',
        'end_date' => '2026-12-02',
        'description' => 'Warehouse handling and safety.',
        'status' => 'active',
    ]);

    $trainee->trainings()->attach($training);

    $this->actingAs($admin)
        ->get(route('trainees.show', $trainee))
        ->assertOk()
        ->assertSee('Viewed Trainee')
        ->assertSee('Warehouse Safety')
        ->assertSee('Operations');
});

test('admin can search training categories from the dashboard', function () {
    $admin = User::factory()->create();

    TrainingCategory::create([
        'name' => 'Technology',
        'slug' => 'technology',
        'description' => 'Technology courses.',
        'status' => 'active',
    ]);

    TrainingCategory::create([
        'name' => 'Finance',
        'slug' => 'finance',
        'description' => 'Finance courses.',
        'status' => 'not_active',
    ]);

    $this->actingAs($admin)
        ->get(route('training-categories.index', ['search' => 'technology']))
        ->assertOk()
        ->assertSee('Technology')
        ->assertDontSee('Finance');
});

test('admin can search professions from the dashboard', function () {
    $admin = User::factory()->create();

    Profession::create([
        'name' => 'Engineer',
        'status' => 'active',
    ]);

    Profession::create([
        'name' => 'Accountant',
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->get(route('professions.index', ['search' => 'engineer']))
        ->assertOk()
        ->assertSee('Engineer')
        ->assertDontSee('Accountant');
});

test('admin can search users from the dashboard', function () {
    $admin = User::factory()->create();

    User::factory()->create([
        'name' => 'Alice Manager',
        'email' => 'alice.manager@example.com',
    ]);

    User::factory()->create([
        'name' => 'Bob Supervisor',
        'email' => 'bob.supervisor@example.com',
    ]);

    $this->actingAs($admin)
        ->get(route('users.index', ['search' => 'alice.manager@example.com']))
        ->assertOk()
        ->assertSee('Alice Manager')
        ->assertDontSee('Bob Supervisor');
});
