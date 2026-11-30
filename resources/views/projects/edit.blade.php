@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')

<h1>Edit Project</h1>

@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div>{{ session('success') }}</div>
@endif

<form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div>
        <label for="title">Project Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $project->title) }}"
            required
        >
        @error('title')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            required
        >{{ old('description', $project->description) }}</textarea>
        @error('description')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label for="technologies">Technologies</label>
        @php
            $selectedTechnologies = old('technologies', $project->getRelation('technologies')->modelKeys());
            $selectedTechnologies = is_array($selectedTechnologies) ? $selectedTechnologies : [];
        @endphp
        <select id="technologies" name="technologies[]" multiple>
            @foreach ($technologies as $technology)
                <option value="{{ $technology->id }}"
                    {{ in_array($technology->id, $selectedTechnologies) ? 'selected' : '' }}>
                    {{ $technology->name }}
                </option>
            @endforeach
        </select>
        @error('technologies')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
        @error('technologies.*')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label for="project_date">Project Date</label>
        <input
            type="date"
            id="project_date"
            name="project_date"
            value="{{ old('project_date', $project->project_date?->format('Y-m-d')) }}"
        >
        @error('project_date')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label for="link">Project Link</label>
        <input
            type="url"
            id="link"
            name="link"
            value="{{ old('link', $project->link) }}"
        >
    </div>

    <br>

    <div>
        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published</option>
        </select>
        @error('status')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label for="thumbnail">Project Thumbnail</label>

        @if ($project->thumbnail)
            <div>
                <p>Current Thumbnail:</p>
                <img
                    src="{{ asset('storage/' . $project->thumbnail) }}"
                    alt="Project Thumbnail"
                    width="200"
                >
            </div>
        @endif

        <input
            type="file"
            name="thumbnail"
            id="thumbnail"
            accept=".jpg,.jpeg,.png,.webp"
        >

        @error('thumbnail')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <br>
    
    <button type="submit">Save Changes</button>

</form>

<br>

<a href="{{ route('projects.show', $project->id) }}">
    Back to Details
</a>

@endsection