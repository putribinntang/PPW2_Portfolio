@extends('layouts.app')

@section('title', 'Experience')

@section('content')
<section class="portfolio-page">
    <div class="portfolio-container">
        <p class="portfolio-eyebrow">Work and involvement</p>
        <h1 class="portfolio-page-title">Experience</h1>
        <div class="portfolio-timeline">
            @forelse ($entries as $experience)
                <article class="portfolio-timeline-entry">
                    <span class="portfolio-timeline-marker" aria-hidden="true"></span>
                    <div class="portfolio-entry-card">
                        <p class="portfolio-entry-date">
                            @if ($experience->start_date)
                                {{ $experience->start_date->format('M Y') }} – {{ $experience->end_date?->format('M Y') ?? 'Present' }}
                            @elseif ($experience->end_date)
                                Until {{ $experience->end_date->format('M Y') }}
                            @else
                                Period not specified
                            @endif
                        </p>
                        <h2>{{ $experience->role }}</h2>
                        <p class="portfolio-entry-subtitle">{{ $experience->organization }}</p>
                        @if ($experience->description)
                            <p class="portfolio-entry-description">{{ $experience->description }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <p class="portfolio-empty-state">No experience entries yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection