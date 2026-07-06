@extends('layouts.app')

@section('title', __('messages.home.title'))

@section('content')
<section class="hero">
    <div class="hero-content">
        <h1>{{ __('messages.home.heading') }}</h1>
        <p class="hero-subtitle">
            {{ __('messages.home.subtitle') }}
        </p>
        <div class="hero-actions">
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">{{ __('messages.home.get_started') }}</a>
            <a href="{{ route('login') }}" class="btn btn-outline btn-lg">{{ __('messages.home.sign_in') }}</a>
        </div>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">📖</div>
            <h3>{{ __('messages.home.feature_subjects_title') }}</h3>
            <p>{{ __('messages.home.feature_subjects_text') }}</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">✏️</div>
            <h3>{{ __('messages.home.feature_homework_title') }}</h3>
            <p>{{ __('messages.home.feature_homework_text') }}</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📅</div>
            <h3>{{ __('messages.home.feature_date_title') }}</h3>
            <p>{{ __('messages.home.feature_date_text') }}</p>
        </div>
    </div>
</section>
@endsection
