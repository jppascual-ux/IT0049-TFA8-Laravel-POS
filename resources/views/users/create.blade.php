<x-app-layout title="New user">
    <div class="page wrap-narrow">
        <a class="back-link" href="{{ route('users.index') }}"><x-icon name="chevron-left" class="h-4 w-4" /> User Accounts</a>
        <header class="mb-[18px]">
            <h1 class="page-title">New user</h1>
            <p class="page-sub">The new user can log in as soon as you save.</p>
        </header>

        <form method="POST" action="{{ route('users.store') }}" class="card p-[22px] sm:p-8" novalidate>
            @csrf
            @include('users._form')
            <div class="form-actions">
                <a class="btn btn-quiet" href="{{ route('users.index') }}">Cancel</a>
                <x-primary-button>Add user</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
