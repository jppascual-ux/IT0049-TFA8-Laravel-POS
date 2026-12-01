<x-app-layout variant="marketing" title="About">
    <section class="wrap pb-10 pt-[52px] text-center sm:pt-[92px]">
        <h1 class="rise mx-auto max-w-[14ch] text-[40px] font-bold leading-[1.07] tracking-tightest sm:text-[64px]" style="--i:0">A point of sale for a small shop.</h1>
        <p class="rise mx-auto mt-4 max-w-[40ch] text-[19px] leading-[1.42] text-graphite sm:text-[21px]" style="--i:1">Staff keep a list of customers and manage who can log in. The app started in CodeIgniter (TFA1–TFA4) and was rebuilt in Laravel from TFA5 onward.</p>
    </section>

    <section class="wrap max-w-3xl pb-16 sm:pb-24">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="card bg-mist p-6 ring-0" data-reveal>
                <h2 class="text-[21px] font-semibold tracking-[-.02em]">Submitted by</h2>
                <dl class="mt-4 space-y-3 text-[15px]">
                    <div><dt class="text-graphite">Student</dt><dd class="font-medium">Jose Luis P. Pascual</dd></div>
                    <div><dt class="text-graphite">Section</dt><dd class="font-medium">TX33</dd></div>
                    <div><dt class="text-graphite">Professor</dt><dd class="font-medium">Mar Eli Sagsagat</dd></div>
                    <div><dt class="text-graphite">Course</dt><dd class="font-medium">IT0049 Web System Technologies</dd></div>
                </dl>
            </div>
            <div class="card bg-mist p-6 ring-0" data-reveal style="--i:1">
                <h2 class="text-[21px] font-semibold tracking-[-.02em]">Built with</h2>
                <ul class="mt-4 space-y-3 text-[15px]">
                    <li><span class="font-medium">Laravel {{ app()->version() }}</span> <span class="text-graphite">on PHP {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}</span></li>
                    <li><span class="font-medium">Laravel Breeze</span> <span class="text-graphite">for login and registration</span></li>
                    <li><span class="font-medium">MySQL</span> <span class="text-graphite">with migrations and seeders</span></li>
                    <li><span class="font-medium">Blade, Tailwind CSS, Alpine.js</span> <span class="text-graphite">built with Vite</span></li>
                </ul>
            </div>
        </div>
        <div class="mt-10 text-center" data-reveal>
            <a class="btn" href="{{ route('home') }}">Choose an activity</a>
        </div>
    </section>
</x-app-layout>
