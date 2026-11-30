<?php

namespace App\Jobs;

use App\Models\Education;
use App\Models\Experience;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class RefreshProfileCaches implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Cache::forget(Experience::CACHE_KEY);
        Cache::remember(
            Experience::CACHE_KEY,
            now()->addHour(),
            fn () => Experience::orderByDesc('start_date')->get()
        );
        Cache::forget(Education::CACHE_KEY);
        Cache::remember(
            Education::CACHE_KEY,
            now()->addHour(),
            fn () => Education::orderByDesc('start_date')->get()
        );
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Profile cache refresh job failed.', [
            'exception' => $exception->getMessage(),
        ]);
    }
}
