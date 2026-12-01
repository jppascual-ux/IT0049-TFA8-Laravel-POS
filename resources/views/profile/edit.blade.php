<x-app-layout title="Profile">
    <div class="page wrap-narrow">
        <header class="mb-5">
            <h1 class="page-title">Profile</h1>
            <p class="page-sub">Your own account. To manage other staff accounts, use <a href="{{ route('users.index') }}">User Accounts</a>.</p>
        </header>

        <div class="space-y-4">
            <section class="card p-[22px] sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </section>
            <section class="card p-[22px] sm:p-8">
                @include('profile.partials.update-password-form')
            </section>
            <section class="card p-[22px] sm:p-8">
                @include('profile.partials.delete-user-form')
            </section>
        </div>
    </div>
</x-app-layout>
