{{-- Server-side search: submits ?search=… to the index action --}}
<form method="GET" action="{{ $action }}" class="search" role="search">
    <label for="search" class="sr-only">{{ $placeholder }}</label>
    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-graphite" />
    <input id="search" type="search" name="search" value="{{ $value }}" placeholder="{{ $placeholder }}" autocomplete="off">
</form>
