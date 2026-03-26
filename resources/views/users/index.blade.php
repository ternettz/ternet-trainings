@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="Users"
        description="Manage admin users and trainees registered in trainings."
        :action-href="route('users.create')"
        action-label="Add user"
    />

    <x-admin.search-card
        :action="route('users.index')"
        label="Search users"
        :value="$search"
        placeholder="Search by user name or email"
    />

    <x-admin.listing-table :paginator="$users">
        <x-slot:head>
            <tr>
                <th style="width: 80px;">#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Created</th>
                <th class="text-end">Actions</th>
            </tr>
        </x-slot:head>

        @forelse ($users as $user)
            <tr>
                <td>{{ $users->firstItem() + $loop->index }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->created_at?->format('Y-m-d') }}</td>
                <td class="text-end">
                    <x-admin.icon-link :href="route('users.edit', $user)" icon="pencil" label="Edit user" variant="outline-dark" />
                    <x-admin.icon-delete :action="route('users.destroy', $user)" label="Delete user" confirm="Delete this user?" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center py-4 text-body-secondary">No users found.</td>
            </tr>
        @endforelse
    </x-admin.listing-table>
@endsection
