<?php

namespace App\Http\Controllers;

use App\Models\Profession;
use App\Models\Trainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainerController extends Controller
{
    /**
     * Display a searchable listing of trainers.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $trainers = Trainer::query()
            ->with(['professionModel', 'trainings'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($trainerQuery) use ($search): void {
                    $trainerQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('professionModel', fn ($professionQuery) => $professionQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('trainers.index', [
            'search' => $search,
            'trainers' => $trainers,
        ]);
    }

    /**
     * Display the specified trainer and trainings conducted.
     */
    public function show(Trainer $trainer): View
    {
        $trainer->load(['professionModel', 'trainings.category']);

        return view('trainers.show', [
            'trainer' => $trainer,
        ]);
    }

    /**
     * Show the form for editing the specified trainer.
     */
    public function edit(Trainer $trainer): View
    {
        return view('trainers.edit', [
            'trainer' => $trainer,
            'professions' => Profession::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified trainer in storage.
     */
    public function update(Request $request, Trainer $trainer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('trainers', 'email')->ignore($trainer->id)],
            'profession_id' => ['required', 'exists:professions,id'],
        ]);

        $trainer->update($validated);

        return redirect()
            ->route('trainers.show', $trainer)
            ->with('status', 'trainer-updated');
    }

    /**
     * Remove the specified trainer from storage.
     */
    public function destroy(Trainer $trainer): RedirectResponse
    {
        $trainer->delete();

        return redirect()
            ->route('trainers.index')
            ->with('status', 'trainer-deleted');
    }
}
