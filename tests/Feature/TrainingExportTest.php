<?php

use App\Models\Profession;
use App\Models\Trainee;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\User;

test('authenticated user can export training trainees as excel', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Engineer',
        'status' => 'active',
    ]);
    $category = TrainingCategory::create([
        'name' => 'Technology',
        'slug' => 'technology',
        'description' => 'Technology courses.',
        'status' => 'active',
    ]);
    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Laravel Export',
        'start_date' => '2026-09-01',
        'end_date' => '2026-09-03',
        'description' => 'Export trainees.',
        'status' => 'active',
    ]);
    $trainee = Trainee::create([
        'profession_id' => $profession->id,
        'name' => 'Excel Trainee',
        'email' => 'excel.trainee@example.com',
        'phone_number' => '0711000000',
    ]);

    $training->trainees()->attach($trainee);

    $response = $this->actingAs($admin)
        ->get(route('trainings.export.excel', $training));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');
    $response->assertHeader('content-disposition', 'attachment; filename="laravel-export-trainees.xls"');
    $response->assertSee('Excel Trainee');
    $response->assertSee('excel.trainee@example.com');
    $response->assertSee('Engineer');
});

test('authenticated user can export training trainees as pdf', function () {
    $admin = User::factory()->create();
    $profession = Profession::create([
        'name' => 'Coordinator',
        'status' => 'active',
    ]);
    $category = TrainingCategory::create([
        'name' => 'Operations',
        'slug' => 'operations',
        'description' => 'Operations courses.',
        'status' => 'active',
    ]);
    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Safety Export',
        'start_date' => '2026-10-01',
        'end_date' => '2026-10-02',
        'description' => 'Export trainees as PDF.',
        'status' => 'active',
    ]);
    $trainee = Trainee::create([
        'profession_id' => $profession->id,
        'name' => 'Pdf Trainee',
        'email' => 'pdf.trainee@example.com',
        'phone_number' => '0722000000',
    ]);

    $training->trainees()->attach($trainee);

    $response = $this->actingAs($admin)
        ->get(route('trainings.export.pdf', $training));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
    $response->assertHeader('content-disposition', 'attachment; filename="safety-export-trainees.pdf"');

    expect($response->getContent())->toStartWith('%PDF-');
    expect($response->getContent())->toContain('Pdf Trainee');
    expect($response->getContent())->toContain('pdf.trainee@example.com');
    expect($response->getContent())->toContain('Coordinator');
});
