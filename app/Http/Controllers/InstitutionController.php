<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstitutionController extends Controller
{
    /**
     * Display a searchable listing of institutions.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        return view('institutions.index', [
            'search' => $search,
            'institutions' => Institution::query()
                ->withCount('trainees')
                ->when($search !== '', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    /**
     * Show the form for creating a new institution.
     */
    public function create(): View
    {
        return view('institutions.create');
    }

    /**
     * Store a newly created institution in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $institution = Institution::create($this->validateInstitution($request));

        return redirect()
            ->route('institutions.show', $institution)
            ->with('status', 'institution-created');
    }

    /**
     * Display the specified institution and linked trainees.
     */
    public function show(Institution $institution): View
    {
        $institution->load([
            'trainees' => fn ($query) => $query->with(['profession', 'trainings'])->latest(),
        ]);

        return view('institutions.show', [
            'institution' => $institution,
        ]);
    }

    /**
     * Show the form for editing the specified institution.
     */
    public function edit(Institution $institution): View
    {
        return view('institutions.edit', [
            'institution' => $institution,
        ]);
    }

    /**
     * Update the specified institution in storage.
     */
    public function update(Request $request, Institution $institution): RedirectResponse
    {
        $institution->update($this->validateInstitution($request, $institution));

        return redirect()
            ->route('institutions.show', $institution)
            ->with('status', 'institution-updated');
    }

    /**
     * Remove the specified institution from storage.
     */
    public function destroy(Institution $institution): RedirectResponse
    {
        $institution->delete();

        return redirect()
            ->route('institutions.index')
            ->with('status', 'institution-deleted');
    }

    /**
     * Validate institution data.
     *
     * @return array<string, mixed>
     */
    protected function validateInstitution(Request $request, ?Institution $institution = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('institutions', 'name')->ignore($institution?->id),
            ],
        ]);
    }
}
