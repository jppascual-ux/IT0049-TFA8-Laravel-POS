@props(['messages'])

@if ($messages)
    @foreach ((array) $messages as $message)
        <p {{ $attributes->merge(['class' => 'field-error']) }}>
            <x-icon name="alert" class="mt-0.5 h-[15px] w-[15px] flex-none" />
            <span>{{ $message }}</span>
        </p>
    @endforeach
@endif
