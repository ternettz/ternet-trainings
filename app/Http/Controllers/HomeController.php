<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\TrainingCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public training catalogue.
     */
    public function __invoke(Request $request): View
    {
        $selectedCategory = null;

        $categories = TrainingCategory::query()
            ->where('status', 'active')
            ->withCount([
                'trainings as active_trainings_count' => fn ($query) => $query->where('status', 'active'),
            ])
            ->orderBy('name')
            ->get()
            ->filter(fn (TrainingCategory $category) => $category->active_trainings_count > 0)
            ->values();

        $trainingsQuery = Training::query()
            ->with('category')
            ->where('status', 'active')
            ->whereHas('category', fn ($query) => $query->where('status', 'active'))
            ->latest('start_date');

        if ($request->filled('category')) {
            $selectedCategory = TrainingCategory::query()
                ->where('status', 'active')
                ->where('slug', $request->string('category'))
                ->first();

            if ($selectedCategory) {
                $trainingsQuery->where('training_category_id', $selectedCategory->id);
            }
        }

        return view('home', [
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'trainings' => $trainingsQuery->paginate(9)->withQueryString(),
        ]);
    }
}
