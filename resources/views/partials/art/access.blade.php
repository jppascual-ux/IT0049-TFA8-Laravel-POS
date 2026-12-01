{{-- TFA8: one Route::resource() line fans out into seven routes, then the auth lock covers them --}}
<div class="art-routes" data-animate aria-hidden="true">
    <div class="art-routes__line"><b>Route</b>::resource('customers', CustomerController::class);</div>
    <div class="art-routes__list">
        @foreach ([['GET', 'index'], ['GET', 'create'], ['POST', 'store'], ['GET', 'show'], ['GET', 'edit'], ['PUT', 'update'], ['DELETE', 'destroy']] as $i => [$verb, $action])
            <div class="art-routes__pill" style="--i: {{ $i }}"><i>{{ $verb }}</i> {{ $action }}</div>
        @endforeach
        <div class="art-routes__lock"><span><x-icon name="lock" class="h-[15px] w-[15px]" /> auth middleware</span></div>
    </div>
</div>
