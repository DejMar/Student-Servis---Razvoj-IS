@extends('layouts.app')

@section('title', __('messages.assignments.edit'))

@section('content')
<div class="page-header">
    <h1>{{ __('messages.assignments.edit') }}</h1>
</div>

<div class="card form-card">
    <form action="{{ route('assignments.update', $assignment) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="subject_id">{{ __('messages.common.subject') }} *</label>
            <select id="subject_id" name="subject_id" required>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ old('subject_id', $assignment->subject_id) == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }}@if($subject->code) ({{ $subject->code }})@endif
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="title">{{ __('messages.common.title') }} *</label>
            <input type="text" id="title" name="title" value="{{ old('title', $assignment->title) }}" required>
        </div>

        <div class="form-group">
            <label for="description">{{ __('messages.common.description') }}</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $assignment->description) }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="due_date">{{ __('messages.common.due_date') }} *</label>
                <input type="date" id="due_date" name="due_date"
                       value="{{ old('due_date', $assignment->due_date->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="status">{{ __('messages.common.status') }} *</label>
                <select id="status" name="status" required>
                    <option value="pending" {{ old('status', $assignment->status) === 'pending' ? 'selected' : '' }}>{{ __('messages.status.pending') }}</option>
                    <option value="completed" {{ old('status', $assignment->status) === 'completed' ? 'selected' : '' }}>{{ __('messages.status.completed') }}</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('assignments.index') }}" class="btn btn-outline">{{ __('messages.common.cancel') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('messages.assignments.update') }}</button>
        </div>
    </form>
</div>
@endsection
