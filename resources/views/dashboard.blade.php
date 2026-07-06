@extends('layouts.app')

@section('title', __('messages.dashboard.title'))

@section('content')
<div class="page-header">
    <div>
        <h1>{{ __('messages.dashboard.title') }}</h1>
        <p class="page-subtitle">{{ __('messages.dashboard.welcome', ['name' => auth()->user()->name]) }}</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('assignments.create') }}" class="btn btn-primary">{{ __('messages.dashboard.add_assignment') }}</a>
        <a href="{{ route('subjects.create') }}" class="btn btn-outline">{{ __('messages.dashboard.add_subject') }}</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-value">{{ $subjectsCount }}</span>
        <span class="stat-label">{{ __('messages.dashboard.subjects') }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-value">{{ $pendingCount }}</span>
        <span class="stat-label">{{ __('messages.dashboard.pending_assignments') }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-value">{{ $upcomingAssignments->count() }}</span>
        <span class="stat-label">{{ __('messages.dashboard.upcoming_deadlines') }}</span>
    </div>
</div>

<section class="card">
    <div class="card-header">
        <h2>{{ __('messages.dashboard.upcoming_heading') }}</h2>
        <a href="{{ route('obligations.index') }}" class="btn btn-outline btn-sm">{{ __('messages.dashboard.view_by_date') }}</a>
    </div>

    @if ($upcomingAssignments->isEmpty())
        <p class="empty-state">{{ __('messages.dashboard.no_upcoming') }}</p>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.title') }}</th>
                        <th>{{ __('messages.common.subject') }}</th>
                        <th>{{ __('messages.common.due_date') }}</th>
                        <th>{{ __('messages.common.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($upcomingAssignments as $assignment)
                        <tr>
                            <td>{{ $assignment->title }}</td>
                            <td>{{ $assignment->subject->name }}</td>
                            <td>{{ $assignment->due_date->locale(app()->getLocale())->translatedFormat('M j, Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $assignment->status }}">
                                    {{ __('messages.status.' . $assignment->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
