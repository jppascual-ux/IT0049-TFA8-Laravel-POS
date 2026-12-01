@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'notice notice-success']) }} role="status">
        <x-icon name="check-circle" />
        <span>{{ $status }}</span>
    </div>
@endif
