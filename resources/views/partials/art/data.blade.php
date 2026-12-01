{{-- TFA6: rows arrive from the database --}}
<div class="mini" data-animate aria-hidden="true">
    <div class="mini-card">
        <p class="mb-1 flex items-center gap-1.5 text-xs font-semibold text-graphite"><x-icon name="database" class="h-4 w-4 text-[#2563eb]" /> customers</p>
        @foreach ([[200, 60, 34], [20, 48, 40], [140, 56, 28], [320, 44, 36]] as $i => [$h, $a, $b])
            <div class="mini-row" style="--i: {{ $i }}">
                <span class="mini-dot" style="background: hsl({{ $h }} 70% 58%)"></span>
                <span class="mini-bar" style="width: {{ $a }}%; background: rgb(var(--graphite) / .5)"></span>
                <span class="mini-bar" style="width: {{ $b }}%"></span>
            </div>
        @endforeach
    </div>
</div>
