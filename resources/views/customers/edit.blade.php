<x-app-layout title="Edit customer">
    <div class="page wrap-narrow">
        <a class="back-link" href="{{ route('customers.show', $customer) }}"><x-icon name="chevron-left" class="h-4 w-4" /> {{ $customer->full_name }}</a>
        <header class="mb-[18px]">
            <h1 class="page-title">Edit customer</h1>
            <p class="page-sub">Changes are saved to customer #{{ $customer->id }}.</p>
        </header>

        <form method="POST" action="{{ route('customers.update', $customer) }}" class="card p-[22px] sm:p-8" novalidate>
            @csrf
            @method('PUT')
            @include('customers._form')
            <div class="form-actions">
                <a class="btn btn-quiet" href="{{ route('customers.show', $customer) }}">Cancel</a>
                <x-primary-button>Save changes</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
