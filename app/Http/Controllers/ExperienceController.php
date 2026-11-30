<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExperienceController extends Controller
{
    private const FIELDS = [
        'role' => 'Role',
        'organization' => 'Organization',
        'description' => 'Description',
        'start_date' => 'Start date',
        'end_date' => 'End date',
    ];

    public function index()
    {
        $entries = Cache::remember(
            Experience::CACHE_KEY,
            now()->addHour(),
            fn () => Experience::orderByDesc('start_date')->get()
        );

        return view('experience', compact('entries'));
    }

    public function adminIndex()
    {
        return view('admin.profile-entries.index', [
            'entries' => Experience::orderByDesc('start_date')->get(),
            'fields' => self::FIELDS,
            'title' => 'Experiences',
            'routeName' => 'admin.experiences',
        ]);
    }

    public function create()
    {
        return $this->form();
    }

    public function store(Request $request)
    {
        Experience::create($this->validated($request));

        return redirect()->route('admin.experiences.index')->with('success', 'Experience saved.');
    }

    public function edit(Experience $experience)
    {
        return $this->form($experience);
    }

    public function update(Request $request, Experience $experience)
    {
        $experience->update($this->validated($request));

        return redirect()->route('admin.experiences.index')->with('success', 'Experience updated.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();

        return redirect()->route('admin.experiences.index')->with('success', 'Experience deleted.');
    }

    private function form(?Experience $entry = null)
    {
        return view('admin.profile-entries.index', [
            'entries' => Experience::orderByDesc('start_date')->get(),
            'fields' => self::FIELDS,
            'title' => 'Experiences',
            'routeName' => 'admin.experiences',
            'entry' => $entry,
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'role' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
    }
}
