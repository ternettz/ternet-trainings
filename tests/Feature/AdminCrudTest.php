<?php

use App\Models\Profession;
use App\Models\Institution;
use App\Models\Trainee;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('authenticated user can manage professions and users', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post(route('professions.store'), [
            'name' => 'Software Engineer',
            'status' => 'active',
        ])
        ->assertRedirect(route('professions.index'));

    $this->assertDatabaseHas('professions', [
        'name' => 'Software Engineer',
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'Jane Student',
            'email' => 'jane@example.com',
            'password' => 'secretpass',
            'password_confirmation' => 'secretpass',
        ])
        ->assertRedirect(route('users.index'));

    $user = User::where('email', 'jane@example.com')->firstOrFail();

    expect(Hash::check('secretpass', $user->password))->toBeTrue();
});

test('training category show page lists trainings that belong to the category', function () {
    $admin = User::factory()->create();
    $category = TrainingCategory::create([
        'name' => 'Technology',
        'slug' => 'technology',
        'description' => 'Technology related training.',
        'status' => 'active',
    ]);

    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Laravel Basics',
        'start_date' => '2026-04-01',
        'end_date' => '2026-04-05',
        'description' => 'Learn Laravel basics.',
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->get(route('training-categories.show', $category))
        ->assertOk()
        ->assertSee($category->name)
        ->assertSee($training->name);
});

test('training category name must be unique', function () {
    $admin = User::factory()->create();

    TrainingCategory::create([
        'name' => 'Technology',
        'slug' => 'technology',
        'description' => 'Technology related training.',
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->post(route('training-categories.store'), [
            'name' => 'Technology',
            'slug' => 'technology-advanced',
            'description' => 'Another technology category.',
            'status' => 'active',
        ])
        ->assertSessionHasErrors(['name']);
});

test('profession name must be unique', function () {
    $admin = User::factory()->create();

    Profession::create([
        'name' => 'Software Engineer',
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->post(route('professions.store'), [
            'name' => 'Software Engineer',
            'status' => 'active',
        ])
        ->assertSessionHasErrors(['name']);
});

test('training detail page shows registered trainees', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Facilitator',
        'status' => 'active',
    ]);
    $trainee = Trainee::create([
        'profession_id' => $profession->id,
        'institution_id' => Institution::create(['name' => 'Facilitator Hub'])->id,
        'name' => 'Registered Trainee',
        'email' => 'trainee@example.com',
        'phone_number' => '0712345678',
    ]);
    $category = TrainingCategory::create([
        'name' => 'Management',
        'slug' => 'management',
        'description' => 'Management courses.',
        'status' => 'active',
    ]);
    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Leadership 101',
        'start_date' => '2026-05-10',
        'end_date' => '2026-05-12',
        'description' => 'Leadership fundamentals.',
        'status' => 'active',
    ]);

    $training->trainees()->attach($trainee);

    $this->actingAs($admin)
        ->get(route('trainings.show', $training))
        ->assertOk()
        ->assertSee($training->name)
        ->assertSee('Registered Trainee')
        ->assertSee('trainee@example.com')
        ->assertSee('0712345678')
        ->assertSee('Facilitator')
        ->assertSee('Facilitator Hub');
});

test('trainer detail page shows conducted trainings', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Instructor',
        'status' => 'active',
    ]);
    $trainer = Trainer::create([
        'profession_id' => $profession->id,
        'name' => 'Lead Trainer',
        'email' => 'trainer@example.com',
    ]);
    $category = TrainingCategory::create([
        'name' => 'Compliance',
        'slug' => 'compliance',
        'description' => 'Compliance courses.',
        'status' => 'active',
    ]);
    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Workplace Ethics',
        'start_date' => '2026-06-01',
        'end_date' => '2026-06-02',
        'description' => 'Ethics training.',
        'status' => 'active',
    ]);

    $trainer->trainings()->attach($training);

    $this->actingAs($admin)
        ->get(route('trainers.show', $trainer))
        ->assertOk()
        ->assertSee('Lead Trainer')
        ->assertSee('trainer@example.com')
        ->assertSee('Instructor')
        ->assertSee('Workplace Ethics')
        ->assertSee('Compliance');
});

test('profession detail page shows linked trainers and trainees', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Consultant',
        'status' => 'active',
    ]);
    $trainer = Trainer::create([
        'profession_id' => $profession->id,
        'name' => 'Profession Trainer',
        'email' => 'profession.trainer@example.com',
    ]);
    $trainee = Trainee::create([
        'profession_id' => $profession->id,
        'institution_id' => Institution::create(['name' => 'Consultant Center'])->id,
        'name' => 'Profession Trainee',
        'email' => 'profession.trainee@example.com',
        'phone_number' => '0780000000',
    ]);

    $this->actingAs($admin)
        ->get(route('professions.show', $profession))
        ->assertOk()
        ->assertSee('Consultant')
        ->assertSee('Profession Trainer')
        ->assertSee('profession.trainer@example.com')
        ->assertSee('Profession Trainee')
        ->assertSee('profession.trainee@example.com')
        ->assertSee('0780000000');
});

test('institution detail page shows linked trainees', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Analyst',
        'status' => 'active',
    ]);
    $institution = Institution::create([
        'name' => 'Insight College',
    ]);
    $trainee = Trainee::create([
        'profession_id' => $profession->id,
        'institution_id' => $institution->id,
        'name' => 'Institution Trainee',
        'email' => 'institution.trainee@example.com',
        'phone_number' => '0780111111',
    ]);

    $this->actingAs($admin)
        ->get(route('institutions.show', $institution))
        ->assertOk()
        ->assertSee('Insight College')
        ->assertSee('Institution Trainee')
        ->assertSee('institution.trainee@example.com');
});

test('authenticated user can edit and delete trainers', function () {
    $admin = User::factory()->create();
    $oldProfession = Profession::create([
        'name' => 'Coach',
        'status' => 'active',
    ]);
    $newProfession = Profession::create([
        'name' => 'Mentor',
        'status' => 'active',
    ]);
    $trainer = Trainer::create([
        'profession_id' => $oldProfession->id,
        'name' => 'Trainer Before',
        'email' => 'trainer.before@example.com',
    ]);

    $this->actingAs($admin)
        ->put(route('trainers.update', $trainer), [
            'name' => 'Trainer After',
            'email' => 'trainer.after@example.com',
            'profession_id' => $newProfession->id,
        ])
        ->assertRedirect(route('trainers.show', $trainer));

    $this->assertDatabaseHas('trainers', [
        'id' => $trainer->id,
        'name' => 'Trainer After',
        'email' => 'trainer.after@example.com',
        'profession_id' => $newProfession->id,
    ]);

    $this->actingAs($admin)
        ->delete(route('trainers.destroy', $trainer))
        ->assertRedirect(route('trainers.index'));

    $this->assertDatabaseMissing('trainers', [
        'id' => $trainer->id,
    ]);
});

test('training index page shows trainee analytics charts', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Chart Profession',
        'status' => 'active',
    ]);
    $institution = Institution::create([
        'name' => 'Chart Institute',
    ]);
    $category = TrainingCategory::create([
        'name' => 'Data Science',
        'slug' => 'data-science',
        'description' => 'Data science trainings.',
        'status' => 'active',
    ]);
    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Analytics Bootcamp',
        'start_date' => '2026-08-01',
        'end_date' => '2026-08-03',
        'description' => 'Analytics course.',
        'status' => 'active',
    ]);
    $trainee = Trainee::create([
        'profession_id' => $profession->id,
        'institution_id' => $institution->id,
        'name' => 'Chart Trainee',
        'email' => 'chart.trainee@example.com',
        'phone_number' => '0712121212',
    ]);

    $training->trainees()->attach($trainee);

    $this->actingAs($admin)
        ->get(route('trainings.index'))
        ->assertOk()
        ->assertSee('Training vs Number of Trainees')
        ->assertSee('Training Category vs Number of Trainees')
        ->assertSee('Analytics Bootcamp')
        ->assertSee('Data Science');
});
