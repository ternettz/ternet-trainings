<?php

namespace App\Http\Controllers;

use App\Models\TrainingCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainingCategoryController extends Controller
{
    /**
     * Display a listing of training categories.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        return view('training-categories.index', [
            'search' => $search,
            'categories' => TrainingCategory::query()
                ->withCount('trainings')
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($categoryQuery) use ($search): void {
                        $categoryQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('slug', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%")
                            ->orWhere('status', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View
    {
        return view('training-categories.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCategory($request);

        $category = TrainingCategory::create($validated);

        return redirect()
            ->route('training-categories.show', $category)
            ->with('status', 'category-created');
    }

    /**
     * Display the specified category and its trainings.
     */
    public function show(TrainingCategory $trainingCategory): View
    {
        $trainingCategory->load(['trainings' => fn ($query) => $query->latest('start_date')]);

        return view('training-categories.show', [
            'category' => $trainingCategory,
        ]);
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(TrainingCategory $trainingCategory): View
    {
        return view('training-categories.edit', [
            'category' => $trainingCategory,
        ]);
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, TrainingCategory $trainingCategory): RedirectResponse
    {
        $trainingCategory->update($this->validateCategory($request, $trainingCategory));

        return redirect()
            ->route('training-categories.show', $trainingCategory)
            ->with('status', 'category-updated');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(TrainingCategory $trainingCategory): RedirectResponse
    {
        $trainingCategory->delete();

        return redirect()
            ->route('training-categories.index')
            ->with('status', 'category-deleted');
    }

    /**
     * Validate and normalize category data.
     *
     * @return array<string, mixed>
     */
    protected function validateCategory(Request $request, ?TrainingCategory $trainingCategory = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('training_categories', 'name')->ignore($trainingCategory?->id),
            ],
            'description' => ['required', 'string'],
            'status' => ['required', Rule::in(['active', 'not_active'])],
        ]);
    }
}
