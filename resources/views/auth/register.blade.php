<x-guest-layout heading="Create an account" subheading="Registered users can manage customer and user records.">
    <form method="POST" action="{{ route('register') }}" class="card p-[22px] sm:p-8" novalidate>
        @csrf

        <div class="field">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" :invalid="$errors->has('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="field">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" :invalid="$errors->has('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" :invalid="$errors->has('password')" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
            <p class="field-hint">At least 8 characters.</p>
        </div>

        <div class="field">
            <x-input-label for="password_confirmation" :value="__('Confirm password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" :invalid="$errors->has('password_confirmation')" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="mt-7">
            <x-primary-button class="w-full">{{ __('Create account') }}</x-primary-button>
        </div>
    </form>

    <p class="mt-6 text-center text-[15px] text-graphite">Already registered? <a href="{{ route('login') }}">Log in</a></p>
</x-guest-layout>
