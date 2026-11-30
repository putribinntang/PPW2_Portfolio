@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section class="portfolio-hero">
    <div class="portfolio-container">
        <div class="portfolio-hero-copy">
            <p class="portfolio-eyebrow">Software Engineering Student · UGM</p>
            <h1>Hi, I’m <span>Putri Bintang.</span></h1>
            <p class="portfolio-lead">I’m a 2nd-year Software Engineering student in UGM, exploring how thoughtful design and technology can come together in useful digital experiences.</p>
            <div class="portfolio-actions">
                <a href="{{ route('projects.index') }}" class="portfolio-button portfolio-button-primary">Explore my projects</a>
                <a href="{{ route('about') }}" class="portfolio-button portfolio-button-secondary">More about me</a>
            </div>
        </div>
    </div>
</section>

@endsection