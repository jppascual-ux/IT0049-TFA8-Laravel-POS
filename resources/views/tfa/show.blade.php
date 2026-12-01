@php
    $n = $activity['number'];
    $theme = $activity['theme'];
    $isTfa8 = $n === 8;
    $art = ['pages' => 'pages', 'data' => 'data', 'form' => 'form', 'access' => 'access'][$theme];
    $icons = ['pages' => 'layout', 'data' => 'database', 'form' => 'form', 'access' => 'lock'];
    $sectionTone = fn (int $i) => $i % 2 === 0 ? 'bg-mist' : 'bg-paper';
    $section = 0;
@endphp
<x-app-layout variant="marketing" :title="'TFA'.$n">
    {{-- Hero --}}
    <section @class(['overflow-hidden pb-14 pt-12 text-center sm:pb-[84px] sm:pt-[84px]', 'bg-black text-[#f5f5f7]' => $isTfa8])>
        <div class="wrap">
            <p class="rise hue hue-{{ $theme }} text-[17px] font-semibold" style="--i:0">TFA{{ $n }}</p>
            <h1 class="rise mx-auto mt-2.5 max-w-[14ch] text-[40px] font-bold leading-[1.07] tracking-tightest sm:text-[64px]" style="--i:1">{{ $activity['title'] }}</h1>
            <p @class(['rise mx-auto mt-4 max-w-[40ch] text-[19px] leading-[1.42] sm:text-[21px]', 'text-[#a1a1a6]' => $isTfa8, 'text-graphite' => ! $isTfa8]) style="--i:2">{{ $activity['summary'] }}</p>
            <div class="rise mt-11 flex justify-center" style="--i:3">@include('partials.art.'.$art)</div>
        </div>
    </section>

    {{-- Try it --}}
    <section class="{{ $sectionTone($section++) }} py-14 sm:py-[88px]">
        <div class="wrap max-w-3xl">
            <h2 class="text-[28px] font-bold leading-[1.14] tracking-[-.028em] sm:text-[40px]" data-reveal>Try it</h2>
            <p class="mt-2.5 max-w-[52ch] text-graphite" data-reveal>{{ $activity['tagline'] }}
                @guest Customer and user pages ask you to log in first. @endguest</p>
            <div class="card mt-7 overflow-hidden" data-reveal>
                @foreach ($activity['features'] as $feature)
                    <a class="group-row" href="{{ route($feature['route']) }}">
                        <span class="row-icon bg-{{ $theme }}"><x-icon :name="$feature['protected'] ? 'list' : $icons[$theme]" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-medium">{{ $feature['label'] }}</span>
                            <span class="mt-0.5 block text-[15px] text-graphite">{{ $feature['text'] }}</span>
                        </span>
                        <span class="flex flex-none items-center gap-1.5 self-center text-graphite">
                            @if ($feature['protected'] && auth()->guest())
                                <span class="badge"><x-icon name="lock" class="h-3 w-3" /> Log in</span>
                            @endif
                            <x-icon name="chevron" class="h-4 w-4 text-hair" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @if ($isTfa8)
        {{-- Live access check --}}
        <section class="{{ $sectionTone($section++) }} py-14 sm:py-[88px]" id="access">
            <div class="wrap max-w-3xl">
                <h2 class="text-[28px] font-bold leading-[1.14] tracking-[-.028em] sm:text-[40px]" data-reveal>Your access right now</h2>
                <p class="mt-2.5 max-w-[52ch] text-graphite" data-reveal>Read from Laravel’s auth session on this request. Log in or out and come back to see it change.</p>
                <div class="mt-7 grid gap-4 sm:grid-cols-[260px_1fr] sm:items-start" data-reveal>
                    <div class="card p-6 text-center">
                        @auth
                            <div class="mx-auto mb-3.5 grid h-[76px] w-[76px] place-items-center rounded-full text-success" style="background: rgb(var(--success) / .12)"><x-icon name="unlock" class="h-[34px] w-[34px]" /></div>
                            <p class="text-[21px] font-bold tracking-[-.02em]">Logged in</p>
                            <p class="mt-1.5 text-[15px] text-graphite">Customer and user pages will load for {{ auth()->user()->name }}.</p>
                            <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf<button class="btn btn-quiet btn-sm" type="submit">Log out</button></form>
                        @else
                            <div class="mx-auto mb-3.5 grid h-[76px] w-[76px] place-items-center rounded-full bg-ink/[.07] text-graphite"><x-icon name="lock" class="h-[34px] w-[34px]" /></div>
                            <p class="text-[21px] font-bold tracking-[-.02em]">Logged out</p>
                            <p class="mt-1.5 text-[15px] text-graphite">Customer and user pages will send you to the login page.</p>
                            <a class="btn btn-sm mt-4" href="{{ route('login') }}">Log in</a>
                        @endauth
                    </div>
                    <dl class="card overflow-hidden">
                        @php
                            $rows = [
                                'auth()->check()' => auth()->check() ? 'true' : 'false',
                                'auth()->id()' => auth()->id() ?? 'null',
                                'user name' => auth()->user()?->name ?? '—',
                                'user email' => auth()->user()?->email ?? '—',
                                'session id' => substr(session()->getId(), 0, 8).'…',
                                'protected routes' => '14 (customers.* + users.*)',
                            ];
                        @endphp
                        @foreach ($rows as $key => $value)
                            <div class="group-row items-center justify-between">
                                <dt class="font-mono text-[13px] text-graphite">{{ $key }}</dt>
                                <dd class="break-all text-right text-[15px]">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </section>
    @endif

    @isset($activity['outcomes'])
        <section class="{{ $sectionTone($section++) }} py-14 sm:py-[88px]">
            <div class="wrap max-w-3xl">
                <h2 class="text-[28px] font-bold leading-[1.14] tracking-[-.028em] sm:text-[40px]" data-reveal>What it teaches</h2>
                <p class="mt-2.5 max-w-[52ch] text-graphite" data-reveal>The learning outcomes on the activity sheet, and where each one lives in the code.</p>
                <div class="card mt-7 overflow-hidden" data-reveal>
                    @foreach ($activity['outcomes'] as $outcome)
                        <div class="group-row">
                            <span class="row-icon bg-success"><x-icon name="check" /></span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-medium">{{ $outcome['text'] }}</span>
                                <code class="mt-0.5 block font-mono text-[13px] text-graphite">{{ $outcome['where'] }}</code>
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endisset

    @isset($activity['requirements'])
        <section class="{{ $sectionTone($section++) }} py-14 sm:py-[88px]">
            <div class="wrap max-w-3xl">
                <h2 class="text-[28px] font-bold leading-[1.14] tracking-[-.028em] sm:text-[40px]" data-reveal>Requirements met</h2>
                <p class="mt-2.5 max-w-[52ch] text-graphite" data-reveal>Each step from the laboratory activity, with where to see it.</p>
                <div class="card mt-7 overflow-hidden" data-reveal>
                    @foreach ($activity['requirements'] as $req)
                        <a class="group-row" href="{{ route($req['route']) }}">
                            <span class="row-icon bg-success"><x-icon name="check" /></span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-medium">{{ $req['text'] }}</span>
                                <span class="mt-0.5 block text-[15px] text-graphite">{{ $req['evidence'] }}</span>
                            </span>
                            <x-icon name="chevron" class="h-4 w-4 flex-none self-center text-hair" />
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endisset

    {{-- Code --}}
    <section class="{{ $sectionTone($section++) }} py-14 sm:py-[88px]">
        <div class="wrap">
            <h2 class="text-[28px] font-bold leading-[1.14] tracking-[-.028em] sm:text-[40px]" data-reveal>How it works</h2>
            <p class="mt-2.5 max-w-[52ch] text-graphite" data-reveal>The key lines, taken from this project.</p>
            <div @class(['mt-7 grid gap-4', 'lg:grid-cols-2' => count($activity['code']) > 1])>
                @foreach ($activity['code'] as $snippet)
                    <figure class="code-card m-0" data-reveal style="--i: {{ $loop->index }}">
                        <figcaption class="border-b border-white/10 px-[18px] py-3 font-mono text-xs text-[#a1a1a6]">{{ $snippet['file'] }}</figcaption>
                        <pre><code>{{ $snippet['code'] }}</code></pre>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Previous / next --}}
    <nav class="wrap grid gap-3 pb-14 pt-3 sm:grid-cols-2 sm:pb-[88px]" aria-label="Other activities">
        @foreach ([[$previous, 'Previous', ''], [$next, 'Next', 'sm:text-right']] as [$other, $hint, $align])
            <a href="{{ $other ? route('tfa.show', $other['number']) : route('home') }}" class="block rounded-[20px] bg-mist px-6 py-[22px] text-ink no-underline transition duration-500 ease-apple hover:-translate-y-[3px] hover:no-underline {{ $align }}">
                <span class="block text-sm text-graphite">{{ $other ? $hint : 'Back to' }}</span>
                <span class="mt-1 block text-[21px] font-semibold tracking-[-.02em]">{{ $other ? 'TFA'.$other['number'].': '.$other['title'] : 'All activities' }}</span>
            </a>
        @endforeach
    </nav>
</x-app-layout>
