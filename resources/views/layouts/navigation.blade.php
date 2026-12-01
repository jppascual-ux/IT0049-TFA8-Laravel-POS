@php
    $links = [
        ['label' => 'Activities', 'route' => 'home', 'active' => request()->routeIs('home', 'tfa.show')],
        ['label' => 'About', 'route' => 'about', 'active' => request()->routeIs('about')],
        ['label' => 'Customers', 'route' => 'customers.index', 'active' => request()->routeIs('customers.*')],
        ['label' => 'Users', 'route' => 'users.index', 'active' => request()->routeIs('users.*')],
    ];
@endphp
<div class="contents" x-data="{ open: false }" @keydown.escape.window="open = false" x-effect="document.body.classList.toggle('overflow-hidden', open)">
    <header class="nav">
        <div class="wrap flex h-[52px] items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-[17px] font-semibold tracking-[-.02em] text-ink no-underline hover:no-underline" aria-label="IT0049 POS home">
                <x-application-logo />
                <span>IT0049 POS</span>
            </a>

            <nav class="hidden items-center gap-7 md:flex" aria-label="Main">
                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}" @class(['nav-link', 'is-active' => $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                @endforeach

                @auth
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 rounded-full py-1 pl-1 pr-3 text-sm text-ink ring-1 ring-ink/10 transition hover:bg-ink/[.05]">
                                <span class="initials h-7 w-7 text-xs" style="--h: {{ crc32(Auth::user()->name) % 360 }}">{{ Auth::user()->initials() }}</span>
                                <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <div class="px-4 pb-2 pt-3 text-xs text-graphite">Signed in as<br><span class="text-sm text-ink">{{ Auth::user()->email }}</span></div>
                            <x-dropdown-link :href="route('dashboard')">Dashboard</x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Log out</x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="nav-link">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-sm">Register</a>
                    </div>
                @endauth
            </nav>

            <button type="button" class="relative -mr-2.5 h-11 w-11 rounded-xl text-ink md:hidden" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" :aria-label="open ? 'Close menu' : 'Open menu'">
                <span class="absolute left-[13px] h-[1.5px] w-[18px] rounded bg-current transition-all duration-500 ease-apple" :class="open ? 'top-[21.5px] rotate-45' : 'top-[18px]'"></span>
                <span class="absolute left-[13px] h-[1.5px] w-[18px] rounded bg-current transition-all duration-500 ease-apple" :class="open ? 'top-[21.5px] -rotate-45' : 'top-[25px]'"></span>
            </button>
        </div>
    </header>

    {{-- Phone menu: full-screen sheet with links that slide in --}}
    <div id="mobile-menu" x-cloak x-show="open" x-transition.opacity.duration.300ms
         class="fixed inset-x-0 bottom-0 top-[52px] z-40 overflow-y-auto bg-paper px-4 pb-12 pt-5 md:hidden">
        <p class="mb-1.5 text-xs text-graphite">Menu</p>
        @foreach ($links as $i => $link)
            <a href="{{ route($link['route']) }}" class="block py-1.5 font-display text-[26px] font-semibold tracking-[-.025em] text-ink no-underline transition duration-500 ease-apple"
               x-bind:style="open ? 'opacity:1;transform:none;transition-delay:{{ 60 + $i * 40 }}ms' : 'opacity:0;transform:translateY(-10px)'">{{ $link['label'] }}</a>
        @endforeach

        <div class="mt-7">
            @auth
                <p class="mb-1.5 text-xs text-graphite">Signed in as {{ Auth::user()->email }}</p>
                <a href="{{ route('dashboard') }}" class="block py-1.5 text-[19px] font-medium text-ink no-underline">Dashboard</a>
                <a href="{{ route('profile.edit') }}" class="block py-1.5 text-[19px] font-medium text-ink no-underline">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full py-1.5 text-left text-[19px] font-medium text-ink">Log out</button>
                </form>
            @else
                <p class="mb-1.5 text-xs text-graphite">Account</p>
                <a href="{{ route('login') }}" class="block py-1.5 text-[19px] font-medium text-ink no-underline">Log in</a>
                <a href="{{ route('register') }}" class="block py-1.5 text-[19px] font-medium text-ink no-underline">Register</a>
            @endauth
        </div>
    </div>
</div>
