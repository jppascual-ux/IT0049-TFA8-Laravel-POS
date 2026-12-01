<x-guest-layout heading="Log in to POS" subheading="Customer and user records are for staff only.">
    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="card p-[22px] sm:p-8" novalidate>
        @csrf

        <div class="field">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" :invalid="$errors->has('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" :invalid="$errors->has('password')" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="mt-5 flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center gap-2 text-[15px] text-ink">
                <input id="remember_me" type="checkbox" name="remember" class="h-[18px] w-[18px] rounded-[5px] border-hair text-action focus:ring-action/30">
                {{ __('Remember me') }}
            </label>
            @if (Route::has('password.request'))
                <a class="text-[15px]" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
            @endif
        </div>

        <div class="mt-7">
            <x-primary-button class="w-full">{{ __('Log in') }}</x-primary-button>
        </div>
    </form>

    <div class="card mt-4 flex items-center justify-between gap-3 px-4 py-3.5 text-sm">
        <p class="text-graphite">Demo <strong class="font-semibold text-ink">admin@pos.test</strong> / <strong class="font-semibold text-ink">password123</strong></p>
        <button type="button" class="btn btn-quiet btn-sm" data-demo-fill data-email="admin@pos.test" data-password="password123">Fill in</button>
    </div>

    <p class="mt-6 text-center text-[15px] text-graphite">New here? <a href="{{ route('register') }}">Create an account</a></p>
</x-guest-layout>
