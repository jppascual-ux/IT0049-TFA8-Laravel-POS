<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Public pages: the activity picker (/) and one page per activity (/tfa/5 … /tfa/8).
 * The content lives in config/activities.php.
 */
class ActivityController extends Controller
{
    public function index(): View
    {
        return view('home', ['activities' => config('activities')]);
    }

    public function show(string $number): View
    {
        $activities = config('activities');
        $activity = $activities[(int) $number];

        return view('tfa.show', [
            'activity' => $activity,
            'previous' => $activities[(int) $number - 1] ?? null,
            'next' => $activities[(int) $number + 1] ?? null,
        ]);
    }
}
