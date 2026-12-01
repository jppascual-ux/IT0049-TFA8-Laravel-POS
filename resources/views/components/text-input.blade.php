@props(['disabled' => false, 'invalid' => false])

<input @disabled($disabled) {{ $attributes->class(['field-input', 'is-invalid' => $invalid])->merge(['aria-invalid' => $invalid ? 'true' : null]) }}>
