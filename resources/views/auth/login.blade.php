@extends('layouts.app')

@section('title', __('messages.auth.login_title'))

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h1>{{ __('messages.auth.sign_in') }}</h1>
        <p class="auth-subtitle">{{ __('messages.auth.sign_in_subtitle') }}</p>

        <form action="{{ route('login') }}" method="POST" class="form">
            @csrf

            <div class="form-group">
                <label for="email">{{ __('messages.common.email') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">{{ __('messages.common.password') }}</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group form-check">
                <label>
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    {{ __('messages.auth.remember_me') }}
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">{{ __('messages.nav.login') }}</button>
        </form>

        <p class="auth-footer">
            {{ __('messages.auth.no_account') }} <a href="{{ route('register') }}">{{ __('messages.nav.register') }}</a>
        </p>
    </div>
</div>
@endsection
