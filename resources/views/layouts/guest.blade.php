@php
    $heading = $attributes->get('heading');
    $subheading = $attributes->get('subheading');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $heading ? $heading.' · ' : '' }}{{ config('app.name', 'IT0049 POS') }}</title>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <script>document.documentElement.classList.add('js');</script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="is-app flex min-h-screen flex-col bg-mist">
        @include('layouts.navigation')

        <main id="main" class="flex-1">
            <div class="mx-auto w-full max-w-[400px] px-4 pb-16 pt-9">
                <div class="mb-6 text-center">
                    @include('partials.lock', ['class' => 'mx-auto mb-3.5 h-[72px] w-16 lock-closing'])
                    @if ($heading)
                        <h1 class="text-[32px] font-bold leading-[1.1] tracking-tightest">{{ $heading }}</h1>
                    @endif
                    @if ($subheading)
                        <p class="mt-2 text-graphite">{{ $subheading }}</p>
                    @endif
                </div>

                @if ($attributes->get('boxed'))
                    <div class="card p-[22px] sm:p-8">{{ $slot }}</div>
                @else
                    {{ $slot }}
                @endif
            </div>
        </main>

        @include('layouts.footer')
    </body>
</html>
