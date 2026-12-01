{{-- TFA5: the four Blade pages --}}
<div class="mini !w-[340px]" data-animate aria-hidden="true">
    <div class="grid grid-cols-2 gap-2.5">
        @foreach (['Landing', 'About', 'Customers', 'Users'] as $i => $page)
            <div class="mini-page" style="--i: {{ $i }}">
                <div class="mini-bar mb-1.5" style="width: 40%; background: rgb(var(--graphite) / .5)"></div>
                <div class="mini-bar mb-1" style="width: 80%"></div>
                <div class="mini-bar" style="width: 60%"></div>
                <p class="mt-1.5 text-[10.5px] font-semibold text-graphite">{{ $page }}</p>
            </div>
        @endforeach
    </div>
</div>
