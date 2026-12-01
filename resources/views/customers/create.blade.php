<x-app-layout title="New customer">
    <div class="page wrap-narrow">
        <a class="back-link" href="{{ route('customers.index') }}"><x-icon name="chevron-left" class="h-4 w-4" /> Customer Accounts</a>
        <header class="mb-[18px]">
            <h1 class="page-title">New customer</h1>
            <p class="page-sub">Full name and email are required.</p>
        </header>

        <form method="POST" action="{{ route('customers.store') }}" class="card p-[22px] sm:p-8" novalidate>
            @csrf
            @include('customers._form')
            <div class="form-actions">
                <a class="btn btn-quiet" href="{{ route('customers.index') }}">Cancel</a>
                <x-primary-button>Add customer</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
