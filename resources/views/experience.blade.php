@extends('layouts.app')

@section('title', 'Experience')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold mb-8">Experience</h1>

    @forelse ($entries as $experience)
        <div class="border rounded-lg p-6 shadow-sm mb-5">
            <h2 class="text-xl font-semibold">{{ $experience->role }}</h2>
            <p class="text-gray-600 mt-2">{{ $experience->organization }}</p>
            <p class="text-gray-500 text-sm mt-1">
                @if ($experience->start_date)
                    {{ $experience->start_date->format('M Y') }}
                    - {{ $experience->end_date?->format('M Y') ?? 'Present' }}
                @elseif ($experience->end_date)
                    Until {{ $experience->end_date->format('M Y') }}
                @else
                    Period not specified
                @endif
            </p>
            <p class="mt-4">{{ $experience->description }}</p>
        </div>
    @empty
        <p class="text-gray-500">No experience entries yet.</p>
    @endforelse
</div>
@endsection