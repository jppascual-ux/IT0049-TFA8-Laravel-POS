<x-app-layout title="Customer Accounts">
    <div class="page wrap">
        <header class="mb-[18px] flex flex-wrap items-end justify-between gap-x-5 gap-y-3.5">
            <div>
                <h1 class="page-title">Customer Accounts</h1>
                <p class="page-sub">{{ $customers->total() }} {{ Str::plural('customer', $customers->total()) }}{{ $search !== '' ? ' match “'.$search.'”' : ' in the database' }}</p>
            </div>
            <a class="btn" href="{{ route('customers.create') }}"><x-icon name="plus" /> New customer</a>
        </header>

        @include('partials.search', ['action' => route('customers.index'), 'value' => $search, 'placeholder' => 'Search customers'])

        <div class="card overflow-hidden">
            @if ($customers->isEmpty())
                <div class="px-5 py-12 text-center text-graphite">
                    @if ($search !== '')
                        <p class="text-[19px] font-semibold text-ink">No matches</p>
                        <p class="mt-1">No customer matches “{{ $search }}”. <a href="{{ route('customers.index') }}">Show all customers</a></p>
                    @else
                        <p class="text-[19px] font-semibold text-ink">No customers yet</p>
                        <p class="mt-1">Add the first customer to start the list.</p>
                        <a class="btn mt-4" href="{{ route('customers.create') }}"><x-icon name="plus" /> New customer</a>
                    @endif
                </div>
            @else
                {{-- Mobile first: rows are contact-style cells; from md they become a table --}}
                <table class="block w-full md:table">
                    <thead class="hidden md:table-header-group">
                        <tr class="text-left text-[13px] font-semibold text-graphite">
                            <th class="w-16 px-4 py-3"><span class="sr-only">Avatar</span></th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Added</th>
                            <th class="w-px px-4 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="block divide-y divide-ink/[.07] md:table-row-group md:divide-y-0">
                        @foreach ($customers as $customer)
                            <tr class="relative grid grid-cols-[40px_1fr_auto] items-center gap-x-3 px-4 py-3 transition-colors hover:bg-ink/[.025] md:table-row md:p-0">
                                <td class="md:border-t md:border-ink/[.07] md:px-4 md:py-3"><span class="initials" style="--h: {{ crc32($customer->full_name) % 360 }}">{{ $customer->initials() }}</span></td>
                                <td class="min-w-0 md:border-t md:border-ink/[.07] md:px-4 md:py-3">
                                    <a href="{{ route('customers.show', $customer) }}" class="block truncate font-medium text-ink no-underline after:absolute after:inset-0 hover:underline md:after:hidden">{{ $customer->full_name }}</a>
                                    <span class="block truncate text-sm text-graphite md:hidden">{{ $customer->email }}</span>
                                </td>
                                <td class="hidden md:table-cell md:border-t md:border-ink/[.07] md:px-4 md:py-3">{{ $customer->email }}</td>
                                <td class="hidden md:table-cell md:border-t md:border-ink/[.07] md:px-4 md:py-3">{{ $customer->phone ?? '—' }}</td>
                                <td class="hidden text-graphite md:table-cell md:border-t md:border-ink/[.07] md:px-4 md:py-3">{{ $customer->created_at->format('M j, Y') }}</td>
                                <td class="relative z-10 md:border-t md:border-ink/[.07] md:px-4 md:py-3 md:text-right">
                                    <a class="btn btn-quiet btn-sm" href="{{ route('customers.edit', $customer) }}" aria-label="Edit {{ $customer->full_name }}">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{ $customers->links('partials.pagination') }}
    </div>
</x-app-layout>
