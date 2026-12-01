@php $isMe = auth()->user()->is($user); @endphp
<x-app-layout :title="$user->name">
    <div class="page wrap-narrow">
        <a class="back-link" href="{{ route('users.index') }}"><x-icon name="chevron-left" class="h-4 w-4" /> User Accounts</a>

        @if (session('error'))
            <div class="notice notice-error" role="alert"><x-icon name="alert" /><span>{{ session('error') }}</span></div>
        @endif

        <div class="card overflow-hidden">
            <div class="flex flex-col items-center px-6 pb-6 pt-8 text-center">
                <span class="initials h-20 w-20 text-[28px]" style="--h: {{ crc32($user->name) % 360 }}">{{ $user->initials() }}</span>
                <h1 class="mt-4 flex items-center gap-2 text-[28px] font-bold leading-tight tracking-[-.03em]">{{ $user->name }}</h1>
                <p class="mt-1 text-[15px] text-graphite">User #{{ $user->id }} @if ($isMe)<span class="badge badge-live ml-1">You</span>@endif</p>
            </div>
            <dl>
                <div class="group-row items-center"><span class="row-icon bg-data"><x-icon name="mail" /></span><dt class="sr-only">Email</dt><dd class="min-w-0 flex-1 truncate">{{ $user->email }}</dd></div>
                <div class="group-row items-center"><span class="row-icon bg-access"><x-icon name="key" /></span><dt class="sr-only">Password</dt><dd class="flex-1">Password stored as a bcrypt hash<span class="block text-sm text-graphite">Never shown or saved as plain text</span></dd></div>
                <div class="group-row items-center"><span class="row-icon bg-form"><x-icon name="calendar" /></span><dt class="sr-only">Joined</dt><dd class="flex-1">Joined {{ $user->created_at->format('F j, Y') }}<span class="block text-sm text-graphite">Last changed {{ $user->updated_at->diffForHumans() }}</span></dd></div>
            </dl>
        </div>

        <div class="mt-5 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-between">
            @if ($isMe)
                <p class="self-center text-sm text-graphite">You can’t delete the account you’re logged in with.</p>
            @else
                <form method="POST" action="{{ route('users.destroy', $user) }}" data-confirm="Delete {{ $user->name }}? They won’t be able to log in any more.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-quiet w-full sm:w-auto"><x-icon name="trash" /> Delete user</button>
                </form>
            @endif
            <a class="btn" href="{{ route('users.edit', $user) }}"><x-icon name="pencil" /> Edit user</a>
        </div>
    </div>
</x-app-layout>
