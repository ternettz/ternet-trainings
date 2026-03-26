@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="Training Categories"
        description="Manage training category records and review their linked trainings."
        :action-href="route('training-categories.create')"
        action-label="Add category"
    />

    <x-admin.search-card
        :action="route('training-categories.index')"
        label="Search categories"
        :value="$search"
        placeholder="Search by category name, slug, description, or status"
    />

    <x-admin.listing-table :paginator="$categories">
        <x-slot:head>
            <tr>
                <th style="width: 80px;">#</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Trainings</th>
                <th class="text-end">Actions</th>
            </tr>
        </x-slot:head>

        @forelse ($categories as $category)
            <tr>
                <td>{{ $categories->firstItem() + $loop->index }}</td>
                <td>{{ $category->name }}</td>
                <td><code>{{ $category->slug }}</code></td>
                <td>
                    <span class="badge {{ $category->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ str_replace('_', ' ', $category->status) }}
                    </span>
                </td>
                <td>{{ $category->trainings_count }}</td>
                <td class="text-end">
                    <x-admin.icon-link :href="route('training-categories.show', $category)" icon="eye" label="View category" />
                    <x-admin.icon-link :href="route('training-categories.edit', $category)" icon="pencil" label="Edit category" variant="outline-dark" />
                    <x-admin.icon-delete :action="route('training-categories.destroy', $category)" label="Delete category" confirm="Delete this category?" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-body-secondary">No training categories found.</td>
            </tr>
        @endforelse
    </x-admin.listing-table>
@endsection
