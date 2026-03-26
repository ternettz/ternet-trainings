@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="Trainees"
        description="Search trainees by name, email, phone number, profession, or institution."
    />

    <x-admin.search-card
        :action="route('trainees.index')"
        label="Search trainees"
        :value="$search"
        placeholder="Search by trainee name, email, phone, profession, or institution"
    />

    <x-admin.listing-table :paginator="$trainees">
        <x-slot:head>
            <tr>
                <th style="width: 80px;">#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Profession</th>
                <th>Institution</th>
                <th>Trainings</th>
                <th class="text-end">Action</th>
            </tr>
        </x-slot:head>

        @forelse ($trainees as $trainee)
            <tr>
                <td>{{ $trainees->firstItem() + $loop->index }}</td>
                <td>{{ $trainee->name }}</td>
                <td>{{ $trainee->email }}</td>
                <td>{{ $trainee->phone_number }}</td>
                <td>{{ $trainee->profession?->name }}</td>
                <td>{{ $trainee->institution?->name }}</td>
                <td>{{ $trainee->trainings->count() }}</td>
                <td class="text-end">
                    <x-admin.icon-link :href="route('trainees.show', $trainee)" icon="eye" label="View trainee trainings" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center py-4 text-body-secondary">No trainees matched your search.</td>
            </tr>
        @endforelse
    </x-admin.listing-table>
@endsection
