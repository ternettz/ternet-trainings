<?php

namespace App\Http\Controllers;

use App\Mail\TraineeRegistrationMail;
use App\Models\Institution;
use App\Models\Profession;
use App\Models\Trainee;
use App\Models\Training;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicTrainingController extends Controller
{
    /**
     * Display the public training detail page.
     */
    public function show(Training $training): View
    {
        abort_unless(
            $training->status === 'active' && optional($training->category)->status === 'active',
            404
        );

        $training->load(['category', 'trainees.profession']);

        return view('public-trainings.show', [
            'training' => $training,
            'institutions' => Institution::query()->orderBy('name')->get(),
            'professions' => Profession::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    /**
     * Register a trainee for the selected training.
     */
    public function register(Request $request, Training $training): RedirectResponse
    {
        abort_unless(
            $training->status === 'active' && optional($training->category)->status === 'active',
            404
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'profession_id' => ['required', Rule::exists('professions', 'id')->where('status', 'active')],
            'institution_id' => ['required'],
            'institution_name' => ['nullable', 'string', 'max:255', 'required_if:institution_id,other'],
        ]);

        $institution = $validated['institution_id'] === 'other'
            ? Institution::query()->firstOrCreate([
                'name' => trim($validated['institution_name']),
            ])
            : Institution::query()->findOrFail($validated['institution_id']);

        $trainee = Trainee::query()->firstOrNew([
            'email' => $validated['email'],
        ]);

        $trainee->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'profession_id' => $validated['profession_id'],
            'institution_id' => $institution->id,
        ]);
        $trainee->save();

        $training->trainees()->syncWithoutDetaching([$trainee->id]);

        Mail::to($trainee->email)
            ->cc('test@gmail.com')
            ->send(new TraineeRegistrationMail($training->loadMissing('category'), $trainee->loadMissing(['profession', 'institution'])));

        return redirect()
            ->route('public-trainings.show', $training)
            ->with('status', 'registration-submitted');
    }
}
