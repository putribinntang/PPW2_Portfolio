@extends('layouts.app')

@section('title', $project->title)

@section('content')

<section class="portfolio-page">
    <div class="portfolio-container portfolio-project-detail">
        @if (session('success'))
            <div class="portfolio-alert" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="portfolio-alert portfolio-alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <a href="{{ route(auth()->user()?->role === 'admin' ? 'admin.projects.index' : 'projects.index') }}" class="portfolio-back-link">← All projects</a>
        <header class="project-detail-header">
            <p class="portfolio-eyebrow">Project</p>
            <h1 class="portfolio-page-title">{{ $project->title }}</h1>
            <div class="project-detail-meta">
                <span>{{ $project->project_date ? \Carbon\Carbon::parse($project->project_date)->format('d F Y') : 'Date not specified' }}</span>
                @if (auth()->user()?->role === 'admin')
                    <span class="project-status project-status-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
                @endif
            </div>
        </header>

        <div class="project-detail-cover">
            @if ($project->thumbnail)
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}">
            @else
                <div class="project-thumbnail-placeholder">Project preview</div>
            @endif
        </div>

        <div class="project-detail-body">
            <section class="project-detail-description">
                <h2>Overview</h2>
                <p>{{ $project->description }}</p>
            </section>

            <aside class="project-detail-sidebar">
                <div>
                    <h2>Technologies</h2>
                    <div class="project-technologies">
                        @forelse ($project->getRelation('technologies') as $tech)
                            <span>{{ $tech->name }}</span>
                        @empty
                            <span>No technologies listed</span>
                        @endforelse
                    </div>
                </div>
                @if ($project->link)
                    <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer" class="portfolio-button portfolio-button-primary">
                        Visit project <span aria-hidden="true">↗</span>
                    </a>
                @endif
            </aside>
        </div>

        <section class="project-gallery">
            <div class="portfolio-section-heading">
                <div>
                    <h2>Project gallery</h2>
                </div>
            </div>

            @if (auth()->user()?->role === 'admin')
                <div class="project-gallery-admin">
                    <p>Upload additional images for this project.</p>
                    @if ($project->images->count() < 10)
                        <form action="{{ route('projects.images.store', $project->id) }}" method="POST" enctype="multipart/form-data" class="project-gallery-upload">
                            @csrf
                            <label for="images">Choose images</label>
                            <input type="file" id="images" name="images[]" accept=".jpg,.jpeg,.png,.webp" multiple required>
                            <p>JPG, JPEG, PNG, or WEBP. Maximum 4 MB per image and 10 images per project.</p>
                            <button type="submit" class="portfolio-button portfolio-button-secondary">Upload gallery</button>
                        </form>
                    @else
                        <p>The gallery has reached the maximum of 10 images.</p>
                    @endif
                </div>
            @endif

            <div class="project-gallery-grid">
                @forelse ($project->images as $image)
                    <article class="project-gallery-item">
                        <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->caption ?? 'Project gallery image' }}">
                        @if ($image->caption)
                            <p class="project-gallery-caption">{{ $image->caption }}</p>
                        @endif

                        @if (auth()->user()?->role === 'admin')
                            <div class="project-gallery-admin-actions">
                                <form action="{{ route('projects.images.update', [$project->id, $image->id]) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <label for="caption-{{ $image->id }}">Caption</label>
                                    <input type="text" id="caption-{{ $image->id }}" name="caption" value="{{ $image->caption }}" placeholder="Add an image caption">
                                    <button type="submit" class="portfolio-button portfolio-button-secondary">Update caption</button>
                                </form>
                                <form action="{{ route('projects.images.destroy', [$project->id, $image->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="portfolio-button portfolio-button-danger">Delete image</button>
                                </form>
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="portfolio-empty-state">Belum ada gambar di galeri project ini.</p>
                @endforelse
            </div>
        </section>

        @if (auth()->user()?->role === 'admin')
            <div class="project-admin-actions">
                <a href="{{ route('projects.edit', $project->id) }}" class="portfolio-button portfolio-button-secondary">Edit project</a>
                <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this project?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="portfolio-button portfolio-button-danger">Delete project</button>
                </form>
            </div>
        @endif
    </div>
</section>

@endsection