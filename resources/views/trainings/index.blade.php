@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="Trainings"
        description="Manage trainings and registered trainees."
        :action-href="route('trainings.create')"
        action-label="Add training"
    />

    <x-admin.search-card
        :action="route('trainings.index')"
        label="Search trainings"
        :value="$search ?? ''"
        placeholder="Search by training name, category, status, date, or description"
    />

    <div class="row g-4 mb-4">
        <div class="col-xl-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h5 mb-1">Training vs Number of Trainees</h2>
                            <p class="text-body-secondary mb-0 small">Line graph showing trainee totals for each training.</p>
                        </div>
                    </div>

                    @if (count($trainingChart['labels']) > 0)
                        <div style="height: 320px;">
                            <canvas id="trainingTraineeLineChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-5 text-body-secondary">No training data available for the current filter.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h5 mb-1">Training Category vs Number of Trainees</h2>
                            <p class="text-body-secondary mb-0 small">Bar graph showing trainee totals grouped by category.</p>
                        </div>
                    </div>

                    @if (count($categoryChart['labels']) > 0)
                        <div style="height: 320px;">
                            <canvas id="trainingCategoryBarChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-5 text-body-secondary">No category data available for the current filter.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <x-admin.listing-table :paginator="$trainings">
        <x-slot:head>
            <tr>
                <th style="width: 80px;">#</th>
                <th>Name</th>
                <th>Category</th>
                <th>Dates</th>
                <th>Status</th>
                <th>Trainees</th>
                <th class="text-end">Actions</th>
            </tr>
        </x-slot:head>

        @forelse ($trainings as $training)
            <tr>
                <td>{{ $trainings->firstItem() + $loop->index }}</td>
                <td>{{ $training->name }}</td>
                <td>{{ $training->category?->name }}</td>
                <td>{{ $training->start_date }} to {{ $training->end_date }}</td>
                <td>{{ ucfirst($training->status) }}</td>
                <td>{{ $training->trainees_count }}</td>
                <td class="text-end">
                    <x-admin.icon-link :href="route('trainings.show', $training)" icon="eye" label="View training" />
                    <x-admin.icon-link :href="route('trainings.edit', $training)" icon="pencil" label="Edit training" variant="outline-dark" />
                    <x-admin.icon-delete :action="route('trainings.destroy', $training)" label="Delete training" confirm="Delete this training?" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center py-4 text-body-secondary">No trainings matched your search.</td>
            </tr>
        @endforelse
    </x-admin.listing-table>

    @if (count($trainingChart['labels']) > 0 || count($categoryChart['labels']) > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
        <script>
            const trainingChart = @json($trainingChart);
            const categoryChart = @json($categoryChart);

            if (trainingChart.labels.length > 0) {
                new Chart(document.getElementById('trainingTraineeLineChart'), {
                    type: 'line',
                    data: {
                        labels: trainingChart.labels,
                        datasets: [{
                            label: 'Trainees',
                            data: trainingChart.data,
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.18)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.28,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            if (categoryChart.labels.length > 0) {
                new Chart(document.getElementById('trainingCategoryBarChart'), {
                    type: 'bar',
                    data: {
                        labels: categoryChart.labels,
                        datasets: [{
                            label: 'Trainees',
                            data: categoryChart.data,
                            backgroundColor: [
                                '#0d6efd',
                                '#198754',
                                '#fd7e14',
                                '#6f42c1',
                                '#dc3545',
                                '#20c997',
                                '#0dcaf0'
                            ],
                            borderRadius: 8
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }
        </script>
    @endif
@endsection
