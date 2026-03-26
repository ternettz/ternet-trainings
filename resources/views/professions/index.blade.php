@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="Professions"
        description="Manage trainer professions used across the system."
        :action-href="route('professions.create')"
        action-label="Add profession"
    />

    <x-admin.search-card
        :action="route('professions.index')"
        label="Search professions"
        :value="$search"
        placeholder="Search by profession name or status"
    />

    <x-admin.listing-table :paginator="$professions">
        <x-slot:head>
            <tr>
                <th style="width: 80px;">#</th>
                <th>Name</th>
                <th>Status</th>
                <th>Trainers</th>
                <th>Trainees</th>
                <th class="text-end">Actions</th>
            </tr>
        </x-slot:head>

        @forelse ($professions as $profession)
            <tr>
                <td>{{ $professions->firstItem() + $loop->index }}</td>
                <td>{{ $profession->name }}</td>
                <td>{{ str_replace('_', ' ', $profession->status) }}</td>
                <td>{{ $profession->trainers_count }}</td>
                <td>{{ $profession->trainees_count }}</td>
                <td class="text-end">
                    <x-admin.icon-link :href="route('professions.show', $profession)" icon="eye" label="View profession" />
                    <x-admin.icon-link :href="route('professions.edit', $profession)" icon="pencil" label="Edit profession" variant="outline-dark" />
                    <x-admin.icon-delete :action="route('professions.destroy', $profession)" label="Delete profession" confirm="Delete this profession?" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-body-secondary">No professions found.</td>
            </tr>
        @endforelse
    </x-admin.listing-table>
@endsection
