@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="Institutions"
        description="Manage institutions linked to registered trainees."
        :action-href="route('institutions.create')"
        action-label="Add institution"
    />

    <x-admin.search-card
        :action="route('institutions.index')"
        label="Search institutions"
        :value="$search"
        placeholder="Search by institution name"
    />

    <x-admin.listing-table :paginator="$institutions">
        <x-slot:head>
            <tr>
                <th style="width: 80px;">#</th>
                <th>Name</th>
                <th>Trainees</th>
                <th class="text-end">Actions</th>
            </tr>
        </x-slot:head>

        @forelse ($institutions as $institution)
            <tr>
                <td>{{ $institutions->firstItem() + $loop->index }}</td>
                <td>{{ $institution->name }}</td>
                <td>{{ $institution->trainees_count }}</td>
                <td class="text-end">
                    <x-admin.icon-link :href="route('institutions.show', $institution)" icon="eye" label="View institution" />
                    <x-admin.icon-link :href="route('institutions.edit', $institution)" icon="pencil" label="Edit institution" variant="outline-dark" />
                    <x-admin.icon-delete :action="route('institutions.destroy', $institution)" label="Delete institution" confirm="Delete this institution?" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center py-4 text-body-secondary">No institutions found.</td>
            </tr>
        @endforelse
    </x-admin.listing-table>
@endsection
