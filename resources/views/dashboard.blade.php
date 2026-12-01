<x-app-layout title="Dashboard">
    <div class="page wrap">
        <header class="mb-6">
            <p class="text-[15px] text-graphite">You’re logged in</p>
            <h1 class="page-title">Welcome, {{ auth()->user()->name }}</h1>
        </header>

        <div class="grid gap-3 sm:grid-cols-2">
            <a href="{{ route('customers.index') }}" class="card group flex items-center gap-4 p-5 text-ink no-underline transition duration-300 ease-apple hover:-translate-y-0.5 hover:no-underline">
                <span class="row-icon bg-data h-11 w-11 rounded-xl"><x-icon name="users" class="h-6 w-6" /></span>
                <span class="flex-1">
                    <span class="block text-[15px] text-graphite">Customer Accounts</span>
                    <span class="block text-[28px] font-bold leading-tight tracking-[-.03em]">{{ $customerCount }} <span class="text-[17px] font-medium text-graphite">{{ Str::plural('customer', $customerCount) }}</span></span>
                </span>
                <x-icon name="chevron" class="h-5 w-5 text-hair transition group-hover:translate-x-0.5" />
            </a>
            <a href="{{ route('users.index') }}" class="card group flex items-center gap-4 p-5 text-ink no-underline transition duration-300 ease-apple hover:-translate-y-0.5 hover:no-underline">
                <span class="row-icon bg-access h-11 w-11 rounded-xl"><x-icon name="key" class="h-6 w-6" /></span>
                <span class="flex-1">
                    <span class="block text-[15px] text-graphite">User Accounts</span>
                    <span class="block text-[28px] font-bold leading-tight tracking-[-.03em]">{{ $userCount }} <span class="text-[17px] font-medium text-graphite">{{ Str::plural('user', $userCount) }}</span></span>
                </span>
                <x-icon name="chevron" class="h-5 w-5 text-hair transition group-hover:translate-x-0.5" />
            </a>
        </div>

        <div class="mt-8 grid gap-4 lg:grid-cols-[1fr_320px]">
            <section>
                <div class="mb-2.5 flex items-end justify-between">
                    <h2 class="text-[21px] font-semibold tracking-[-.02em]">Newest customers</h2>
                    <a href="{{ route('customers.create') }}" class="text-[15px]">Add customer</a>
                </div>
                <div class="card overflow-hidden">
                    @forelse ($latestCustomers as $customer)
                        <a href="{{ route('customers.show', $customer) }}" class="group-row items-center">
                            <span class="initials" style="--h: {{ crc32($customer->full_name) % 360 }}">{{ $customer->initials() }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-medium">{{ $customer->full_name }}</span>
                                <span class="block truncate text-sm text-graphite">{{ $customer->email }}</span>
                            </span>
                            <x-icon name="chevron" class="h-4 w-4 flex-none text-hair" />
                        </a>
                    @empty
                        <p class="p-6 text-center text-graphite">No customers yet.</p>
                    @endforelse
                </div>
            </section>

            <aside class="card self-start p-5">
                <div class="flex items-center gap-2 text-success"><x-icon name="shield" class="h-5 w-5" /><span class="text-[15px] font-semibold">Access check</span></div>
                <p class="mt-2 text-[15px] text-graphite">This page, and every customer and user page, is behind Laravel’s <code class="font-mono text-[13px] text-ink">auth</code> middleware. Log out and open <code class="font-mono text-[13px] text-ink">/customers</code>: you’ll be sent to the login page.</p>
                <a href="{{ route('tfa.show', 8) }}#access" class="mt-3 inline-block text-[15px]">See your session on the TFA8 page</a>
            </aside>
        </div>
    </div>
</x-app-layout>
