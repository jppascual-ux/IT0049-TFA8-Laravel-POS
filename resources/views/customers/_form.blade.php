{{-- Shared by create and edit. $customer is a new or existing Customer. --}}
@if ($errors->any())
    <div class="notice notice-error" role="alert">
        <x-icon name="alert" />
        <div>
            <strong class="text-ink">Fix {{ $errors->count() === 1 ? '1 field' : $errors->count().' fields' }} to continue.</strong>
        </div>
    </div>
@endif

<div class="field">
    <x-input-label for="full_name">Full name <span class="font-normal text-graphite">(required)</span></x-input-label>
    <x-text-input id="full_name" name="full_name" type="text" maxlength="100" autocomplete="name"
                  :value="old('full_name', $customer->full_name)" :invalid="$errors->has('full_name')" />
    <x-input-error :messages="$errors->get('full_name')" />
</div>

<div class="field">
    <x-input-label for="email">Email <span class="font-normal text-graphite">(required)</span></x-input-label>
    <x-text-input id="email" name="email" type="email" maxlength="100" autocomplete="email"
                  :value="old('email', $customer->email)" :invalid="$errors->has('email')" />
    <x-input-error :messages="$errors->get('email')" />
</div>

<div class="field">
    <x-input-label for="phone" value="Phone" />
    <x-text-input id="phone" name="phone" type="tel" maxlength="20" autocomplete="tel"
                  :value="old('phone', $customer->phone)" :invalid="$errors->has('phone')" />
    <x-input-error :messages="$errors->get('phone')" />
    <p class="field-hint">Optional. Numbers, spaces, +, - and parentheses.</p>
</div>
