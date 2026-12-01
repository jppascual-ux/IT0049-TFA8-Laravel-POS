<x-app-layout variant="marketing" title="Activities">
    <section class="wrap pb-9 pt-[52px] text-center sm:pb-14 sm:pt-[92px]">
        <h1 class="rise mx-auto max-w-[13ch] text-[40px] font-bold leading-[1.07] tracking-tightest sm:text-[64px] lg:max-w-[15ch] lg:text-[80px]" style="--i:0">The POS, rebuilt in Laravel.</h1>
        <p class="rise mx-auto mt-4 max-w-[34ch] text-[19px] leading-[1.42] text-graphite sm:text-[21px]" style="--i:1">IT0049 activities TFA5 to TFA8. Choose one to see what it added, then try it live.</p>
        <div class="rise mt-7 flex flex-wrap justify-center gap-3" style="--i:2">
            @auth
                <a class="btn" href="{{ route('dashboard') }}">Open dashboard</a>
            @else
                <a class="btn" href="{{ route('login') }}">Log in</a>
            @endauth
            <a class="btn btn-ghost" href="#activities">Choose an activity</a>
        </div>
        @guest
            <p class="rise mt-[18px] text-sm text-graphite" style="--i:3">Demo account: <strong class="text-ink">admin@pos.test</strong> / <strong class="text-ink">password123</strong></p>
        @endguest
    </section>

    <section id="activities" class="wrap scroll-mt-16" aria-label="Activities">
        <div class="grid gap-3 md:grid-cols-2">
            @php $tfa8 = $activities[8]; @endphp
            <article class="flex min-h-[580px] flex-col overflow-hidden rounded-4xl bg-black px-[22px] pt-11 text-center text-[#f5f5f7] sm:min-h-[640px] sm:pt-[60px] md:col-span-2" data-reveal>
                <p class="hue hue-access text-[17px] font-semibold">TFA8</p>
                <h2 class="mx-auto mt-1.5 max-w-[16ch] text-[32px] font-bold leading-[1.1] tracking-[-.03em] sm:text-[40px] lg:text-[56px]">{{ $tfa8['title'] }}</h2>
                <p class="mx-auto mt-3 max-w-[38ch] text-[#a1a1a6]">One resource route per record type, Breeze for login and registration, and the auth middleware in front of every customer and user page.</p>
                <div class="mt-[22px] flex flex-wrap justify-center gap-3">
                    <a class="btn btn-light" href="{{ route('tfa.show', 8) }}">Explore TFA8</a>
                    @guest
                        <a class="btn btn-ghost-light" href="{{ route('login') }}">Log in</a>
                    @else
                        <a class="btn btn-ghost-light" href="{{ route('customers.index') }}">Customer Accounts</a>
                    @endguest
                </div>
                <div class="mt-auto flex justify-center pb-10 pt-9">@include('partials.art.access')</div>
            </article>

            @foreach ([7 => 'form', 6 => 'data'] as $n => $art)
                @php $a = $activities[$n]; @endphp
                <article class="flex min-h-[520px] flex-col overflow-hidden rounded-4xl bg-mist px-[22px] pt-11 text-center sm:pt-[60px]" data-reveal style="--i: {{ $loop->iteration }}">
                    <p class="hue hue-{{ $a['theme'] }} text-[17px] font-semibold">TFA{{ $n }}</p>
                    <h2 class="mx-auto mt-1.5 max-w-[16ch] text-[32px] font-bold leading-[1.1] tracking-[-.03em] sm:text-[40px]">{{ $a['title'] }}</h2>
                    <p class="mx-auto mt-3 max-w-[36ch] text-graphite">{{ $a['tagline'] }}</p>
                    <div class="mt-[22px] flex flex-wrap justify-center gap-3">
                        <a class="btn" href="{{ route('tfa.show', $n) }}">Explore TFA{{ $n }}</a>
                    </div>
                    <div class="mt-auto pb-10 pt-9">@include('partials.art.'.$art)</div>
                </article>
            @endforeach

            @php $tfa5 = $activities[5]; @endphp
            <article class="flex flex-col items-center gap-8 overflow-hidden rounded-4xl bg-mist px-[22px] py-11 text-center sm:py-[60px] md:col-span-2 md:flex-row md:px-14 md:text-left" data-reveal>
                <div class="md:flex-1">
                    <p class="hue hue-pages text-[17px] font-semibold">TFA5</p>
                    <h2 class="mt-1.5 text-[32px] font-bold leading-[1.1] tracking-[-.03em] sm:text-[40px]">{{ $tfa5['title'] }}</h2>
                    <p class="mx-auto mt-3 max-w-[36ch] text-graphite md:mx-0">{{ $tfa5['tagline'] }}</p>
                    <div class="mt-[22px]"><a class="btn" href="{{ route('tfa.show', 5) }}">Explore TFA5</a></div>
                </div>
                <div class="md:flex-1">@include('partials.art.pages')</div>
            </article>
        </div>

        <p class="pb-2 pt-10 text-center text-sm text-graphite">Customer and user pages need a login since TFA8. Every sample account uses the password <strong class="text-ink">password123</strong>.</p>
    </section>
</x-app-layout>
