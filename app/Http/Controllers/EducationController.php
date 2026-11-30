<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EducationController extends Controller
{
    private const FIELDS = [
        'institution' => 'Institution',
        'degree' => 'Degree',
        'description' => 'Description',
        'start_date' => 'Start date',
        'end_date' => 'End date',
    ];

    public function index()
    {
        $entries = Cache::remember(
            Education::CACHE_KEY,
            now()->addHour(),
            fn () => Education::orderByDesc('start_date')->get()
        );

        return view('education', compact('entries'));
    }

    public function adminIndex()
    {
        return view('admin.profile-entries.index', [
            'entries' => Education::orderByDesc('start_date')->get(),
            'fields' => self::FIELDS,
            'title' => 'Educations',
            'routeName' => 'admin.educations',
        ]);
    }

    public function create()
    {
        return $this->form();
    }

    public function store(Request $request)
    {
        Education::create($this->validated($request));

        return redirect()->route('admin.educations.index')->with('success', 'Education saved.');
    }

    public function edit(Education $education)
    {
        return $this->form($education);
    }

    public function update(Request $request, Education $education)
    {
        $education->update($this->validated($request));

        return redirect()->route('admin.educations.index')->with('success', 'Education updated.');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        return redirect()->route('admin.educations.index')->with('success', 'Education deleted.');
    }

    private function form(?Education $entry = null)
    {
        return view('admin.profile-entries.index', [
            'entries' => Education::orderByDesc('start_date')->get(),
            'fields' => self::FIELDS,
            'title' => 'Educations',
            'routeName' => 'admin.educations',
            'entry' => $entry,
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'institution' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
    }
}
