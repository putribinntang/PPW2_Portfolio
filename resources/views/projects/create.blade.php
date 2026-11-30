
@extends('layouts.app')

@section('title', 'Add Project')

@section('content')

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

<h1>Add Project</h1>

<form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div>
        <label for="title">Project Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title') }}"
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
        >{{ old('description') }}</textarea>
        @error('description')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label for="technologies">Technologies</label>
        @php
            $selectedTechnologies = old('technologies', []);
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
            value="{{ old('project_date') }}"
        >
        @error('project_date')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label for="link">Link Project</label>
        <input
            type="url"
            id="link"
            name="link"
            value="{{ old('link') }}"
        >
    </div>

    <br>

    <div>
        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
        </select>
        @error('status')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label for="thumbnail">Project Thumbnail</label>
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

    <button type="submit">Add Project</button>

</form>

<br>

<a href="{{ route('admin.projects.index') }}">
    Back to Projects
</a>

@endsection