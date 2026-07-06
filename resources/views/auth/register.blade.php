@extends('layouts.app')

@section('title', __('messages.auth.register_title'))

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h1>{{ __('messages.auth.create_account') }}</h1>
        <p class="auth-subtitle">{{ __('messages.auth.create_account_subtitle') }}</p>

        <form action="{{ route('register') }}" method="POST" class="form">
            @csrf

            <div class="form-group">
                <label for="name">{{ __('messages.auth.full_name') }}</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">{{ __('messages.common.email') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">{{ __('messages.common.password') }}</label>
                <input type="password" id="password" name="password" required minlength="8">
            </div>

            <div class="form-group">
                <label for="password_confirmation">{{ __('messages.auth.confirm_password') }}</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">{{ __('messages.nav.register') }}</button>
        </form>

        <p class="auth-footer">
            {{ __('messages.auth.has_account') }} <a href="{{ route('login') }}">{{ __('messages.auth.sign_in') }}</a>
        </p>
    </div>
</div>
@endsection
