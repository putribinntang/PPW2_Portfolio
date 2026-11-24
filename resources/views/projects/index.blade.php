
@extends('layouts.app')

@section('title', 'Projects')

@section('content')

@if (session('success'))
    <div>
        {{ session('success') }}
    </div>
@endif

<h1>Projects</h1>

<a href="{{ route('projects.create') }}">Add Project</a>
<br>
<a href="{{ route('projects.trash') }}">Trash</a>

<form action="{{ route('projects.index') }}"
      method="GET"
      style="margin: 20px 0;">

    <input
        type="text"
        name="search"
        value="{{ $search }}"
        placeholder="Search project title..."
    >

    <select name="per_page">
        <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>
            5 data
        </option>
        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>
            10 data
        </option>
        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>
            25 data
        </option>
    </select>

    <select name="technology">
        <option value="">Semua Technology</option>

        @foreach ($technologies as $item)
            <option value="{{ $item->id }}"
                {{ request('technology') == $item->id ? 'selected' : '' }}>
                {{ $item->name }}
            </option>
        @endforeach
    </select>

    <select name="status">
        <option value="">Semua Status</option>
        <option value="draft" {{ $status == 'draft' ? 'selected' : '' }}>
            Draft
        </option>
        <option value="published" {{ $status == 'published' ? 'selected' : '' }}>
            Published
        </option>
    </select>

    <select name="sort">
        <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>
            Tanggal Terbaru
        </option>
        <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>
            Tanggal Terlama
        </option>
    </select>

    <button type="submit">Search / Apply</button>

    <a href="{{ route('projects.index') }}">Reset</a>
</form>

<p>
    {{ $projects->total() }} hasil ditemukan.
</p>

@if ($projects->count() > 0)

    <div class="project-grid">

        @foreach ($projects as $project)
            <div class="project-card">

                {{-- Project Thumbnail --}}
                @if ($project->thumbnail)
                    <img
                        src="{{ asset('storage/' . $project->thumbnail) }}"
                        alt="{{ $project->title }}"
                        class="project-thumbnail"
                    >
                @else
                    <div class="project-thumbnail-placeholder">
                        No Thumbnail
                    </div>
                @endif

                <div class="project-card-content">

                    <h2>{{ $project->title }}</h2>

                    <p>
                        {{ $project->project_date
                            ? \Carbon\Carbon::parse($project->project_date)->format('d M Y')
                            : 'Tanggal belum tersedia' }}
                    </p>

                    <p>{{ Str::limit($project->description, 100) }}</p>

                    <div class="project-technologies">
                        @forelse ($project->technologies ?? [] as $tech)
                            <span>{{ $tech->name }}</span>
                        @empty
                            <span>Belum ada teknologi</span>
                        @endforelse
                    </div>
                    
                    <a href="{{ route('projects.show', $project->id) }}">
                        View Project
                    </a>

                </div>
            </div>
        @endforeach

    </div>

    <div>
        Showing {{ $projects->firstItem() }}
        to {{ $projects->lastItem() }}
        of {{ $projects->total() }} projects.
        <br>
        Page: {{ $projects->currentPage() }}
        <br>
        Data per page: {{ $projects->perPage() }}
    </div>

    <div>
        {{ $projects->links() }}
    </div>

@else
    <p>Project not found.</p>
@endif

@endsection