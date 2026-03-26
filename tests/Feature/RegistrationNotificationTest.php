<?php

use App\Mail\TraineeRegistrationMail;
use App\Models\Institution;
use App\Models\Profession;
use App\Models\Training;
use App\Models\TrainingCategory;
use Illuminate\Support\Facades\Mail;

test('registration sends confirmation email to trainee and copy to admin inbox', function () {
    Mail::fake();

    $profession = Profession::create([
        'name' => 'Consultant',
        'status' => 'active',
    ]);
    $institution = Institution::create([
        'name' => 'Strategy Institute',
    ]);

    $category = TrainingCategory::create([
        'name' => 'Strategy',
        'slug' => 'strategy',
        'description' => 'Strategy training',
        'status' => 'active',
    ]);

    $training = Training::create([
        'training_category_id' => $category->id,
        'name' => 'Strategic Planning',
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-12',
        'description' => 'Strategic planning workshop.',
        'status' => 'active',
    ]);

    $this->post(route('public-trainings.register', $training), [
        'name' => 'Email Recipient',
        'email' => 'recipient@example.com',
        'phone_number' => '0788001122',
        'profession_id' => $profession->id,
        'institution_id' => $institution->id,
    ])->assertRedirect(route('public-trainings.show', $training));

    Mail::assertSent(TraineeRegistrationMail::class, function (TraineeRegistrationMail $mail) {
        return $mail->hasTo('recipient@example.com')
            && $mail->hasCc('test@gmail.com')
            && $mail->training->name === 'Strategic Planning';
    });
});
