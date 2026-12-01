{{-- Shared by create and edit. $user is a new or existing User. --}}
@php $isEdit = $user->exists; @endphp

@if ($errors->any())
    <div class="notice notice-error" role="alert">
        <x-icon name="alert" />
        <div><strong class="text-ink">Fix {{ $errors->count() === 1 ? '1 field' : $errors->count().' fields' }} to continue.</strong></div>
    </div>
@endif

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <x-input-label for="name">Name <span class="font-normal text-graphite">(required)</span></x-input-label>
        <x-text-input id="name" name="name" type="text" maxlength="255" autocomplete="off"
                      :value="old('name', $user->name)" :invalid="$errors->has('name')" />
        <x-input-error :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="email">Email <span class="font-normal text-graphite">(required)</span></x-input-label>
        <x-text-input id="email" name="email" type="email" maxlength="255" autocomplete="off"
                      :value="old('email', $user->email)" :invalid="$errors->has('email')" />
        <x-input-error :messages="$errors->get('email')" />
        <p class="field-hint">They log in with this. It must be unique.</p>
    </div>
</div>

<div class="mb-3.5 mt-7 border-t border-ink/[.07] pt-[22px]">
    <p class="text-[19px] font-semibold tracking-[-.02em]">Password</p>
    <p class="mt-0.5 text-sm text-graphite">{{ $isEdit ? 'Leave both boxes empty to keep the current password.' : 'At least 8 characters. Laravel stores it as a bcrypt hash.' }}</p>
</div>

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <x-input-label for="password">{{ $isEdit ? 'New password' : 'Password' }} @unless ($isEdit)<span class="font-normal text-graphite">(required)</span>@endunless</x-input-label>
        <x-text-input id="password" name="password" type="password" autocomplete="new-password" :invalid="$errors->has('password')" />
        <x-input-error :messages="$errors->get('password')" />
    </div>
    <div>
        <x-input-label for="password_confirmation">Confirm password</x-input-label>
        <x-text-input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
    </div>
</div>
