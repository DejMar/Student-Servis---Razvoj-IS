@extends('layouts.app')

@section('title', __('messages.assignments.title'))

@section('content')
<div class="page-header">
    <div>
        <h1>{{ __('messages.assignments.title') }}</h1>
        <p class="page-subtitle">{{ __('messages.assignments.subtitle') }}</p>
    </div>
    <a href="{{ route('assignments.create') }}" class="btn btn-primary">{{ __('messages.assignments.add') }}</a>
</div>

@if ($assignments->isEmpty())
    <div class="card empty-card">
        <p class="empty-state">{{ __('messages.assignments.empty') }}</p>
        <a href="{{ route('assignments.create') }}" class="btn btn-primary">{{ __('messages.assignments.add') }}</a>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.title') }}</th>
                        <th>{{ __('messages.common.subject') }}</th>
                        <th>{{ __('messages.common.due_date') }}</th>
                        <th>{{ __('messages.common.status') }}</th>
                        <th>{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($assignments as $assignment)
                        <tr class="{{ $assignment->isOverdue() ? 'row-overdue' : '' }}">
                            <td>
                                <strong>{{ $assignment->title }}</strong>
                                @if ($assignment->description)
                                    <br><small class="text-muted">{{ Str::limit($assignment->description, 60) }}</small>
                                @endif
                            </td>
                            <td>{{ $assignment->subject->name }}</td>
                            <td>{{ $assignment->due_date->locale(app()->getLocale())->translatedFormat('M j, Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $assignment->status }}">
                                    {{ __('messages.status.' . $assignment->status) }}
                                </span>
                                @if ($assignment->isOverdue())
                                    <span class="badge badge-overdue">{{ __('messages.status.overdue') }}</span>
                                @endif
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-outline btn-sm">{{ __('messages.common.edit') }}</a>
                                <form action="{{ route('assignments.destroy', $assignment) }}" method="POST" class="inline-form"
                                      onsubmit="return confirm(@json(__('messages.assignments.confirm_delete')))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">{{ __('messages.common.delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
