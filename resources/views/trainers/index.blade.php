@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="Trainers"
        description="Search trainers by name, email, or profession."
    />

    <x-admin.search-card
        :action="route('trainers.index')"
        label="Search trainers"
        :value="$search"
        placeholder="Search by trainer name, email, or profession"
    />

    <x-admin.listing-table :paginator="$trainers">
        <x-slot:head>
            <tr>
                <th style="width: 80px;">#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Profession</th>
                <th>Trainings</th>
                <th class="text-end">Actions</th>
            </tr>
        </x-slot:head>

        @forelse ($trainers as $trainer)
            <tr>
                <td>{{ $trainers->firstItem() + $loop->index }}</td>
                <td>{{ $trainer->name }}</td>
                <td>{{ $trainer->email }}</td>
                <td>{{ $trainer->professionModel?->name }}</td>
                <td>{{ $trainer->trainings->count() }}</td>
                <td class="text-end">
                    <x-admin.icon-link :href="route('trainers.show', $trainer)" icon="eye" label="View trainer" />
                    <x-admin.icon-link :href="route('trainers.edit', $trainer)" icon="pencil" label="Edit trainer" variant="outline-dark" />
                    <x-admin.icon-delete :action="route('trainers.destroy', $trainer)" label="Delete trainer" confirm="Delete this trainer?" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-body-secondary">No trainers matched your search.</td>
            </tr>
        @endforelse
    </x-admin.listing-table>
@endsection
