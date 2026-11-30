<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalProjects' => Project::count(),

            'totalPublished' => Project::where('status', 'published')->count(),

            'totalDraft' => Project::where('status', 'draft')->count(),

            'latestProjects' => Project::latest()->take(5)->get(),

            'totalMessages' => Contact::count(),

            'unreadMessages' => Contact::where('is_read', false)->count(),
            'pendingJobs' => DB::table('jobs')->whereNull('reserved_at')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
            'experienceCacheExists' => Cache::has(Experience::CACHE_KEY),
            'educationCacheExists' => Cache::has(Education::CACHE_KEY),
        ]);
    }
}