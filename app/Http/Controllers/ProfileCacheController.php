<?php

namespace App\Http\Controllers;

use App\Jobs\RefreshProfileCaches;
use App\Models\Education;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;

class ProfileCacheController extends Controller
{
    public function clear(): RedirectResponse
    {
        Cache::forget(Experience::CACHE_KEY);
        Cache::forget(Education::CACHE_KEY);

        return redirect()->route('dashboard')->with('success', 'Experience and education caches cleared.');
    }

    public function refresh(): RedirectResponse
    {
        RefreshProfileCaches::dispatch();

        return redirect()->route('dashboard')->with('success', 'Profile cache refresh queued.');
    }
}
