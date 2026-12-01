<x-app-layout title="Edit user">
    <div class="page wrap-narrow">
        <a class="back-link" href="{{ route('users.show', $user) }}"><x-icon name="chevron-left" class="h-4 w-4" /> {{ $user->name }}</a>
        <header class="mb-[18px]">
            <h1 class="page-title">Edit user</h1>
            <p class="page-sub">Update {{ $user->name }}’s details or set a new password.</p>
        </header>

        <form method="POST" action="{{ route('users.update', $user) }}" class="card p-[22px] sm:p-8" novalidate>
            @csrf
            @method('PUT')
            @include('users._form')
            <div class="form-actions">
                <a class="btn btn-quiet" href="{{ route('users.show', $user) }}">Cancel</a>
                <x-primary-button>Save changes</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
