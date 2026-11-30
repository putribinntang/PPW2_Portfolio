@extends('layouts.app')

@section('title', 'Education')

@section('content')

<div class="max-w-4xl mx-auto py-10 px-6">

    <h1 class="text-3xl font-bold mb-8">Education</h1>

    @forelse ($entries as $education)
        <div class="border rounded-lg p-6 shadow-sm mb-5">
            <h2 class="text-xl font-semibold">{{ $education->institution }}</h2>
            <p class="text-gray-600 mt-2">{{ $education->degree }}</p>
            <p class="text-gray-500 text-sm mt-1">
                @if ($education->start_date)
                    {{ $education->start_date->format('Y') }}
                    - {{ $education->end_date?->format('Y') ?? 'Present' }}
                @elseif ($education->end_date)
                    Until {{ $education->end_date->format('Y') }}
                @else
                    Period not specified
                @endif
            </p>
            <p class="mt-4">{{ $education->description }}</p>
        </div>
    @empty
        <p class="text-gray-500">No education entries yet.</p>
    @endforelse

</div>

@endsection