<x-app-layout :title="$customer->full_name">
    <div class="page wrap-narrow">
        <a class="back-link" href="{{ route('customers.index') }}"><x-icon name="chevron-left" class="h-4 w-4" /> Customer Accounts</a>

        <div class="card overflow-hidden">
            <div class="flex flex-col items-center px-6 pb-6 pt-8 text-center">
                <span class="initials h-20 w-20 text-[28px]" style="--h: {{ crc32($customer->full_name) % 360 }}">{{ $customer->initials() }}</span>
                <h1 class="mt-4 text-[28px] font-bold leading-tight tracking-[-.03em]">{{ $customer->full_name }}</h1>
                <p class="mt-1 text-[15px] text-graphite">Customer #{{ $customer->id }}</p>
            </div>
            <dl>
                <div class="group-row items-center"><span class="row-icon bg-data"><x-icon name="mail" /></span><dt class="sr-only">Email</dt><dd class="min-w-0 flex-1 truncate"><a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a></dd></div>
                <div class="group-row items-center"><span class="row-icon bg-pages"><x-icon name="phone" /></span><dt class="sr-only">Phone</dt><dd class="flex-1">{{ $customer->phone ?? 'No phone number' }}</dd></div>
                <div class="group-row items-center"><span class="row-icon bg-form"><x-icon name="calendar" /></span><dt class="sr-only">Added</dt><dd class="flex-1">Added {{ $customer->created_at->format('F j, Y') }}<span class="block text-sm text-graphite">Last changed {{ $customer->updated_at->diffForHumans() }}</span></dd></div>
            </dl>
        </div>

        <div class="mt-5 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-between">
            <form method="POST" action="{{ route('customers.destroy', $customer) }}" data-confirm="Delete {{ $customer->full_name }}? This can’t be undone.">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger-quiet w-full sm:w-auto"><x-icon name="trash" /> Delete customer</button>
            </form>
            <a class="btn" href="{{ route('customers.edit', $customer) }}"><x-icon name="pencil" /> Edit customer</a>
        </div>
    </div>
</x-app-layout>
