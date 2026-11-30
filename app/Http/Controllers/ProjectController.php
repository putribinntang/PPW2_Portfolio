<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProjectController extends Controller
{


    
    public function index(Request $request)
    {
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';

        $query = Project::with('technologies');

        // Pengunjung hanya dapat melihat project published
        if (!$isAdmin) {
            $query->published();
        } elseif (in_array($request->status, ['draft', 'published'], true)) {
            $query->where('status', $request->status);
        }

        // Search judul dan deskripsi
        $query->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        });

        // Filter teknologi
        $query->when($request->technology, function ($query, $technology) {
            $query->whereHas('technologies', function ($q) use ($technology) {
                $q->where('technologies.id', $technology);
            });
        });

        // Sorting
        $sort = $request->get('sort') === 'oldest' ? 'oldest' : 'newest';
        $direction = $sort === 'oldest' ? 'asc' : 'desc';
        $query->orderByRaw('project_date IS NULL')
            ->orderBy('project_date', $direction)
            ->orderBy('created_at', $direction);

        // Jumlah data per halaman
        $perPage = in_array((int) $request->per_page, [5, 10, 25])
            ? (int) $request->per_page
            : 10;

        $projects = $query->paginate($perPage)->withQueryString();

        $technologies = Technology::orderBy('name')->get();

        $search = $request->search;
        $status = $request->status;

        return view('projects.index', compact(
            'projects',
            'technologies',
            'search',
            'perPage',
            'status',
            'sort'
        ));
    }

    public function create()
    {
        return view('projects.create', [
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['integer', 'distinct', 'exists:technologies,id'],
            'link' => ['nullable', 'url'],
            'project_date' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=400,min_height=300'],
        ]);

        $technologyIds = $validatedData['technologies'] ?? [];
        unset($validatedData['technologies']);

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');

            if ($thumbnail === false) {
                return back()->withErrors(['thumbnail' => 'Thumbnail upload failed.'])->withInput();
            }

            $validatedData['thumbnail'] = $thumbnail;
        }

        $project = Project::create($validatedData);
        $project->technologies()->sync($technologyIds);

        return redirect()->route('projects.index')
            ->with('success', 'Project successfully added.');
    }

    public function show(Project $project)
    {
        abort_unless(
            $project->status === 'published' || auth()->user()?->role === 'admin',
            404
        );

        $project->load('technologies');

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $project->load('technologies');

        return view('projects.edit', [
            'project' => $project,
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['integer', 'distinct', 'exists:technologies,id'],
            'link' => ['nullable', 'url'],
            'project_date' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=400,min_height=300'],
        ]);

        $technologyIds = $validatedData['technologies'] ?? [];
        unset($validatedData['technologies']);

        $oldThumbnail = $project->thumbnail;
        $newThumbnail = null;

        if ($request->hasFile('thumbnail')) {
            $newThumbnail = $request->file('thumbnail')->store('thumbnails', 'public');

            if ($newThumbnail === false) {
                return back()->withErrors(['thumbnail' => 'Thumbnail upload failed.'])->withInput();
            }

            $validatedData['thumbnail'] = $newThumbnail;
        }

        $project->update($validatedData);
        $project->technologies()->sync($technologyIds);

        if ($newThumbnail && $oldThumbnail) {
            Storage::disk('public')->delete($oldThumbnail);
        }

        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Project successfully updated.');
    }
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project successfully deleted.');
    }

    public function trash()
    {
        $projects = Project::onlyTrashed()->get();

        return view('projects.trash', compact('projects'));
    }

    public function restore($id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);

        $project->restore();

        return redirect()->route('projects.trash')
            ->with('success', 'Project successfully restored.');
    }

    public function forceDelete($id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);

        // Hapus thumbnail project
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        // Hapus semua gambar gallery
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
            $image->delete();
        }

        // Hapus project secara permanen
        $project->forceDelete();

        return redirect()->route('projects.trash')
            ->with('success', 'Project successfully deleted permanently.');
    }
}