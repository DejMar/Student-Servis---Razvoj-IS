@extends('layouts.app')

@section('title', __('messages.assignments.add'))

@section('content')
<div class="page-header">
    <h1>{{ __('messages.assignments.add') }}</h1>
</div>

@if ($subjects->isEmpty())
    <div class="card empty-card">
        <p class="empty-state">{{ __('messages.assignments.need_subject') }}</p>
        <a href="{{ route('subjects.create') }}" class="btn btn-primary">{{ __('messages.assignments.create_subject') }}</a>
    </div>
@else
    <div class="card form-card">
        <form action="{{ route('assignments.store') }}" method="POST" class="form">
            @csrf

            <div class="form-group">
                <label for="subject_id">{{ __('messages.common.subject') }} *</label>
                <select id="subject_id" name="subject_id" required>
                    <option value="">{{ __('messages.assignments.select_subject') }}</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }}@if($subject->code) ({{ $subject->code }})@endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="title">{{ __('messages.common.title') }} *</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="description">{{ __('messages.common.description') }}</label>
                <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="due_date">{{ __('messages.common.due_date') }} *</label>
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}" required>
                </div>

                <div class="form-group">
                    <label for="status">{{ __('messages.common.status') }} *</label>
                    <select id="status" name="status" required>
                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>{{ __('messages.status.pending') }}</option>
                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>{{ __('messages.status.completed') }}</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('assignments.index') }}" class="btn btn-outline">{{ __('messages.common.cancel') }}</a>
                <button type="submit" class="btn btn-primary">{{ __('messages.assignments.save') }}</button>
            </div>
        </form>
    </div>
@endif
@endsection
