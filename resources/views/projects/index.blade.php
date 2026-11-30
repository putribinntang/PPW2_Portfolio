
@extends('layouts.app')

@section('title', 'Projects')

@section('content')

@php
    $projectIndexRoute = auth()->user()?->role === 'admin'
        ? 'admin.projects.index'
        : 'projects.index';
@endphp

<section class="portfolio-page portfolio-projects-page">
    <div class="portfolio-container">
        @if (session('success'))
            <div class="portfolio-alert" role="status">{{ session('success') }}</div>
        @endif

        <div class="portfolio-section-heading">
            <div>
                <p class="portfolio-eyebrow">Selected work</p>
                <h1 class="portfolio-page-title">Projects</h1>
                <p class="portfolio-muted">A collection of projects, ideas, and things I’ve built.</p>
            </div>
            @if (auth()->user()?->role === 'admin')
                <div class="portfolio-admin-links">
                    <a class="portfolio-button portfolio-button-primary" href="{{ route('projects.create') }}">Add Project</a>
                    <a class="portfolio-button portfolio-button-secondary" href="{{ route('projects.trash') }}">Trash</a>
                </div>
            @endif
        </div>

        <form action="{{ route($projectIndexRoute) }}" method="GET" class="portfolio-project-filters">
            <label class="portfolio-search-field">
                <span class="sr-only">Search project title</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke-width="1.7" />
                    <path d="m16 16 4 4" stroke-width="1.7" stroke-linecap="round" />
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search projects...">
            </label>

            <label>
                <span class="sr-only">Projects per page</span>
                <select name="per_page">
                    <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5 per page</option>
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 per page</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 per page</option>
                </select>
            </label>

            <label>
                <span class="sr-only">Filter by technology</span>
                <select name="technology">
                    <option value="">All technologies</option>
                    @foreach ($technologies as $item)
                        <option value="{{ $item->id }}" {{ request('technology') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            @if (auth()->user()?->role === 'admin')
                <label>
                    <span class="sr-only">Filter by status</span>
                    <select name="status">
                        <option value="">All statuses</option>
                        <option value="draft" {{ $status == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ $status == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </label>
            @endif

            <label>
                <span class="sr-only">Sort projects</span>
                <select name="sort">
                    <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest first</option>
                    <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Oldest first</option>
                </select>
            </label>

            <button type="submit" class="portfolio-button portfolio-button-primary">Apply filters</button>
            <a href="{{ route($projectIndexRoute) }}" class="portfolio-reset-link">Reset</a>
        </form>

        <p class="portfolio-result-count">
            {{ $projects->total() }} {{ \Illuminate\Support\Str::plural('project', $projects->total()) }} found
        </p>

        @if ($projects->count() > 0)
            <div class="project-grid">
                @foreach ($projects as $project)
                    <a href="{{ route('projects.show', $project->id) }}" class="project-card" aria-label="View project: {{ $project->title }}">
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="project-thumbnail">
                        @else
                            <div class="project-thumbnail-placeholder">Project preview</div>
                        @endif

                        <div class="project-card-content">
                            <div class="project-card-meta">
                                <span>{{ $project->project_date ? \Carbon\Carbon::parse($project->project_date)->format('d M Y') : 'Date not specified' }}</span>
                                @if (auth()->user()?->role === 'admin')
                                    <span class="project-status project-status-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
                                @endif
                            </div>
                            <h2>{{ $project->title }}</h2>
                            <p class="project-description">{{ Str::limit($project->description, 120) }}</p>
                            <div class="project-technologies">
                                @foreach ($project->getRelation('technologies') as $tech)
                                    <span>{{ $tech->name }}</span>
                                @endforeach
                            </div>
                            <span class="project-card-link">View project <span aria-hidden="true">→</span></span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="portfolio-pagination">
                <p>
                    Showing {{ $projects->firstItem() }}–{{ $projects->lastItem() }} of {{ $projects->total() }}
                    · Page {{ $projects->currentPage() }} of {{ $projects->lastPage() }}
                </p>
                {{ $projects->links() }}
            </div>
        @else
            <div class="portfolio-empty-state portfolio-project-empty">
                <h2>No projects found</h2>
                <p>Try a different search or remove some filters.</p>
                <a class="portfolio-button portfolio-button-secondary" href="{{ route($projectIndexRoute) }}">Clear filters</a>
            </div>
        @endif
    </div>
</section>

@endsection