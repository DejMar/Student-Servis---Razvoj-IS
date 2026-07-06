@extends('layouts.app')

@section('title', __('messages.subjects.title'))

@section('content')
<div class="page-header">
    <div>
        <h1>{{ __('messages.subjects.title') }}</h1>
        <p class="page-subtitle">{{ __('messages.subjects.subtitle') }}</p>
    </div>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary">{{ __('messages.subjects.add') }}</a>
</div>

@if ($subjects->isEmpty())
    <div class="card empty-card">
        <p class="empty-state">{{ __('messages.subjects.empty') }}</p>
        <a href="{{ route('subjects.create') }}" class="btn btn-primary">{{ __('messages.subjects.add') }}</a>
    </div>
@else
    <div class="card-grid">
        @foreach ($subjects as $subject)
            <div class="card subject-card">
                <div class="card-header">
                    <h2>{{ $subject->name }}</h2>
                    @if ($subject->code)
                        <span class="badge badge-code">{{ $subject->code }}</span>
                    @endif
                </div>

                @if ($subject->description)
                    <p class="card-text">{{ $subject->description }}</p>
                @endif

                <p class="card-meta">{{ __('messages.subjects.assignments_count', ['count' => $subject->assignments_count]) }}</p>

                <div class="card-actions">
                    <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-outline btn-sm">{{ __('messages.common.edit') }}</a>
                    <form action="{{ route('subjects.destroy', $subject) }}" method="POST" class="inline-form"
                          onsubmit="return confirm(@json(__('messages.subjects.confirm_delete')))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">{{ __('messages.common.delete') }}</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
