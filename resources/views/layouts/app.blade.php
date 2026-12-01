@php
    $variant = $attributes->get('variant', 'app');   // app | marketing
    $title = $attributes->get('title');
    // Breeze uses these status codes for inline messages on the profile page, not toasts.
    $inlineStatuses = ['profile-updated', 'password-updated', 'verification-link-sent'];
    $toast = session('status');
    if (in_array($toast, $inlineStatuses, true)) {
        $toast = null;
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
        <meta name="theme-color" content="#000000" media="(prefers-color-scheme: dark)">
        <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name', 'IT0049 POS') }}</title>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <script>document.documentElement.classList.add('js');</script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="{{ $variant === 'marketing' ? 'is-marketing bg-paper' : 'is-app bg-mist' }} flex min-h-screen flex-col">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-2 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-paper">Skip to content</a>

        @include('layouts.navigation')

        @if ($toast)
            <div class="island" role="status" aria-live="polite" data-island title="Dismiss">
                <x-icon name="check-circle" class="h-5 w-5 flex-none text-[#30d158]" />
                <span>{{ $toast }}</span>
            </div>
        @endif

        @isset($header)
            <header class="wrap pt-7 sm:pt-12">
                {{ $header }}
            </header>
        @endisset

        <main id="main" class="flex-1">
            {{ $slot }}
        </main>

        @include('layouts.footer')
    </body>
</html>
