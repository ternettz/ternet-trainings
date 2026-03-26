<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\TrainingCategory;
use App\Support\SimplePdfBuilder;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainingController extends Controller
{
    /**
     * Display a listing of trainings.
     */
    public function index(): View
    {
        $search = trim((string) request()->string('search'));
        $trainingQuery = Training::query()
            ->with('category')
            ->withCount('trainees')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($trainingQuery) use ($search): void {
                    $trainingQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhere('start_date', 'like', "%{$search}%")
                        ->orWhere('end_date', 'like', "%{$search}%")
                        ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$search}%"));
                });
            });

        $chartTrainings = (clone $trainingQuery)
            ->orderBy('start_date')
            ->get();

        $categoryChart = $chartTrainings
            ->groupBy(fn (Training $training) => $training->category?->name ?? 'Uncategorized')
            ->map(fn ($trainings) => $trainings->sum('trainees_count'));

        return view('trainings.index', [
            'search' => $search,
            'trainingChart' => [
                'labels' => $chartTrainings->map(fn (Training $training) => $training->name)->all(),
                'data' => $chartTrainings->map(fn (Training $training) => $training->trainees_count)->all(),
            ],
            'categoryChart' => [
                'labels' => $categoryChart->keys()->values()->all(),
                'data' => $categoryChart->values()->all(),
            ],
            'trainings' => $trainingQuery
                ->latest('start_date')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    /**
     * Show the form for creating a new training.
     */
    public function create(): View
    {
        return view('trainings.create', $this->formData());
    }

    /**
     * Store a newly created training in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTraining($request);

        $training = Training::create($validated);

        return redirect()
            ->route('trainings.show', $training)
            ->with('status', 'training-created');
    }

    /**
     * Display the specified training.
     */
    public function show(Training $training): View
    {
        $training->load(['category', 'trainees.profession', 'trainees.institution']);

        return view('trainings.show', [
            'training' => $training,
        ]);
    }

    /**
     * Export trainees for the selected training as a PDF file.
     */
    public function exportPdf(Training $training): Response
    {
        $training->load(['category', 'trainees.profession']);

        $pdf = app(SimplePdfBuilder::class)->buildTrainingTraineesReport(
            title: sprintf('Training Trainees Report - %s', $training->name),
            metadata: [
                'Training' => $training->name,
                'Category' => $training->category?->name ?? 'N/A',
                'Dates' => sprintf('%s to %s', $training->start_date, $training->end_date),
                'Status' => ucfirst($training->status),
                'Registered Trainees' => (string) $training->trainees->count(),
            ],
            rows: $training->trainees
                ->values()
                ->map(fn ($trainee, $index) => [
                    (string) ($index + 1),
                    $trainee->name,
                    $trainee->email,
                    $trainee->phone_number,
                    $trainee->profession?->name ?? 'N/A',
                ])
                ->all()
        );

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => sprintf('attachment; filename="%s"', $this->exportFileName($training, 'pdf')),
        ]);
    }

    /**
     * Export trainees for the selected training as an Excel-compatible file.
     */
    public function exportExcel(Training $training): Response
    {
        $training->load(['category', 'trainees.profession']);

        $html = view('trainings.exports.trainees-excel', [
            'training' => $training,
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => sprintf('attachment; filename="%s"', $this->exportFileName($training, 'xls')),
        ]);
    }

    /**
     * Show the form for editing the specified training.
     */
    public function edit(Training $training): View
    {
        return view('trainings.edit', $this->formData([
            'training' => $training,
        ]));
    }

    /**
     * Update the specified training in storage.
     */
    public function update(Request $request, Training $training): RedirectResponse
    {
        $validated = $this->validateTraining($request);

        $training->update($validated);

        return redirect()
            ->route('trainings.show', $training)
            ->with('status', 'training-updated');
    }

    /**
     * Remove the specified training from storage.
     */
    public function destroy(Training $training): RedirectResponse
    {
        $training->delete();

        return redirect()
            ->route('trainings.index')
            ->with('status', 'training-deleted');
    }

    /**
     * Build shared form data.
     *
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    protected function formData(array $extra = []): array
    {
        return array_merge([
            'categories' => TrainingCategory::orderBy('name')->get(),
            'statuses' => ['draft', 'active', 'completed', 'cancelled'],
        ], $extra);
    }

    /**
     * Validate training payload.
     *
     * @return array<string, mixed>
     */
    protected function validateTraining(Request $request): array
    {
        return $request->validate([
            'training_category_id' => ['required', 'exists:training_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'active', 'completed', 'cancelled'])],
        ]);
    }

    /**
     * Build a safe export filename for the selected training.
     */
    protected function exportFileName(Training $training, string $extension): string
    {
        return Str::slug($training->name).'-trainees.'.$extension;
    }
}
