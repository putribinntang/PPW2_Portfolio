<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Contact;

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
        ]);
    }
}