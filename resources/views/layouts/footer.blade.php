<footer class="border-t border-ink/[.07] py-6 text-xs text-graphite {{ request()->routeIs('home', 'tfa.show', 'about') ? 'bg-mist' : '' }}">
    <div class="wrap grid gap-2.5 sm:grid-cols-[1fr_auto] sm:items-center">
        <p>IT0049 Web System Technologies. Jose Luis P. Pascual, TX33. Built with Laravel {{ app()->version() }}.</p>
        <nav class="flex flex-wrap gap-x-[18px] gap-y-1.5" aria-label="Activities">
            @foreach ([5, 6, 7, 8] as $n)
                <a href="{{ route('tfa.show', $n) }}" class="text-graphite no-underline hover:text-ink">TFA{{ $n }}</a>
            @endforeach
            <a href="{{ route('about') }}" class="text-graphite no-underline hover:text-ink">About</a>
        </nav>
    </div>
</footer>
