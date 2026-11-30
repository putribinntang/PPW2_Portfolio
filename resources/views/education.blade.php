@extends('layouts.app')

@section('title', 'Education')

@section('content')

<section class="portfolio-page">
    <div class="portfolio-container">
        <p class="portfolio-eyebrow">Learning journey</p>
        <h1 class="portfolio-page-title">Education</h1>
        <div class="portfolio-timeline">
            @forelse ($entries as $education)
                <article class="portfolio-timeline-entry">
                    <span class="portfolio-timeline-marker" aria-hidden="true"></span>
                    <div class="portfolio-entry-card">
                        <p class="portfolio-entry-date">
                            @if ($education->start_date)
                                {{ $education->start_date->format('Y') }} – {{ $education->end_date?->format('Y') ?? 'Present' }}
                            @elseif ($education->end_date)
                                Until {{ $education->end_date->format('Y') }}
                            @else
                                Period not specified
                            @endif
                        </p>
                        <h2>{{ $education->institution }}</h2>
                        <p class="portfolio-entry-subtitle">{{ $education->degree }}</p>
                        @if ($education->description)
                            <p class="portfolio-entry-description">{{ $education->description }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <p class="portfolio-empty-state">No education entries yet.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection