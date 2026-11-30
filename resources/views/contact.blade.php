@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section class="portfolio-page">
    <div class="portfolio-container portfolio-narrow">
        <p class="portfolio-eyebrow">Get in touch</p>
        <h1 class="portfolio-page-title">Contact</h1>
        <p class="portfolio-lead portfolio-contact-intro">
            Have a question or an idea to share? Send me a message using the form below.
        </p>

        @if (session('success'))
            <div class="portfolio-alert" role="status">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="portfolio-contact-form">
            @csrf

            <div class="portfolio-contact-field">
                <label for="name">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    placeholder="Your name"
                    autocomplete="name"
                    maxlength="255"
                    required
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                >
                @error('name')
                    <p class="portfolio-contact-error" id="name-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="portfolio-contact-field">
                <label for="email">Email / Nomor HP / WhatsApp</label>
                <input
                    id="email"
                    name="email"
                    type="text"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email atau nomor yang bisa dihubungi"
                    maxlength="255"
                    required
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                >
                @error('email')
                    <p class="portfolio-contact-error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="portfolio-contact-field portfolio-contact-field-full">
                <label for="subject">Subject</label>
                <input
                    id="subject"
                    name="subject"
                    type="text"
                    value="{{ old('subject') }}"
                    placeholder="What would you like to discuss?"
                    maxlength="255"
                    required
                    @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror
                >
                @error('subject')
                    <p class="portfolio-contact-error" id="subject-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="portfolio-contact-field portfolio-contact-field-full">
                <label for="message">Message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="7"
                    maxlength="10000"
                    placeholder="Write your message here..."
                    required
                    @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                >{{ old('message') }}</textarea>
                @error('message')
                    <p class="portfolio-contact-error" id="message-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="portfolio-contact-submit">
                <button type="submit" class="portfolio-button portfolio-button-primary">Send message</button>
            </div>
        </form>
    </div>
</section>
@endsection
