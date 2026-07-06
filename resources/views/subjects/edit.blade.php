@extends('layouts.app')

@section('title', __('messages.subjects.edit'))

@section('content')
<div class="page-header">
    <h1>{{ __('messages.subjects.edit') }}</h1>
</div>

<div class="card form-card">
    <form action="{{ route('subjects.update', $subject) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">{{ __('messages.subjects.name') }} *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $subject->name) }}" required>
        </div>

        <div class="form-group">
            <label for="code">{{ __('messages.subjects.code') }}</label>
            <input type="text" id="code" name="code" value="{{ old('code', $subject->code) }}" placeholder="{{ __('messages.subjects.code_placeholder') }}">
        </div>

        <div class="form-group">
            <label for="description">{{ __('messages.common.description') }}</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $subject->description) }}</textarea>
        </div>

        <div class="form-actions">
            <a href="{{ route('subjects.index') }}" class="btn btn-outline">{{ __('messages.common.cancel') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('messages.subjects.update') }}</button>
        </div>
    </form>
</div>
@endsection
