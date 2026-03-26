<?php

namespace App\Http\Controllers;

use App\Models\Profession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfessionController extends Controller
{
    /**
     * Display a listing of professions.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        return view('professions.index', [
            'search' => $search,
            'professions' => Profession::query()
                ->withCount(['trainers', 'trainees'])
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($professionQuery) use ($search): void {
                        $professionQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('status', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    /**
     * Show the form for creating a new profession.
     */
    public function create(): View
    {
        return view('professions.create');
    }

    /**
     * Store a newly created profession in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $profession = Profession::create($this->validateProfession($request));

        return redirect()
            ->route('professions.index')
            ->with('status', 'profession-created');
    }

    /**
     * Display the specified profession with its trainers and trainees.
     */
    public function show(Profession $profession): View
    {
        $profession->load([
            'trainers' => fn ($query) => $query->withCount('trainings')->latest(),
            'trainees' => fn ($query) => $query->withCount('trainings')->latest(),
        ]);

        return view('professions.show', [
            'profession' => $profession,
        ]);
    }

    /**
     * Show the form for editing the specified profession.
     */
    public function edit(Profession $profession): View
    {
        return view('professions.edit', [
            'profession' => $profession,
        ]);
    }

    /**
     * Update the specified profession in storage.
     */
    public function update(Request $request, Profession $profession): RedirectResponse
    {
        $profession->update($this->validateProfession($request, $profession));

        return redirect()
            ->route('professions.index')
            ->with('status', 'profession-updated');
    }

    /**
     * Remove the specified profession from storage.
     */
    public function destroy(Profession $profession): RedirectResponse
    {
        $profession->delete();

        return redirect()
            ->route('professions.index')
            ->with('status', 'profession-deleted');
    }

    /**
     * Validate profession data.
     *
     * @return array<string, mixed>
     */
    protected function validateProfession(Request $request, ?Profession $profession = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('professions', 'name')->ignore($profession?->id),
            ],
            'status' => ['required', Rule::in(['active', 'not_active'])],
        ]);
    }
}
