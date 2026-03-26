<?php

namespace App\Http\Controllers;

use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TraineeController extends Controller
{
    /**
     * Display a searchable listing of trainees.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $trainees = Trainee::query()
            ->with(['profession', 'institution', 'trainings'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($traineeQuery) use ($search): void {
                    $traineeQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%")
                        ->orWhereHas('profession', fn ($professionQuery) => $professionQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('institution', fn ($institutionQuery) => $institutionQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('trainees.index', [
            'search' => $search,
            'trainees' => $trainees,
        ]);
    }

    /**
     * Display the specified trainee and attended trainings.
     */
    public function show(Trainee $trainee): View
    {
        $trainee->load(['profession', 'institution', 'trainings.category']);

        return view('trainees.show', [
            'trainee' => $trainee,
        ]);
    }
}
