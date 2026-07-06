@extends('layouts.app')

@section('title', __('messages.obligations.title'))

@section('content')
<div class="page-header">
    <div>
        <h1>{{ __('messages.obligations.title') }}</h1>
        <p class="page-subtitle">{{ __('messages.obligations.subtitle') }}</p>
    </div>
</div>

<div class="obligations-layout">
    <aside class="card calendar-sidebar">
        <h2>{{ __('messages.obligations.select_date') }}</h2>
        <form action="{{ route('obligations.index') }}" method="GET" class="form date-picker-form">
            <div class="form-group">
                <input type="date" id="date" name="date" value="{{ $date }}" class="date-input">
            </div>
            <button type="submit" class="btn btn-primary btn-block">{{ __('messages.obligations.view') }}</button>
        </form>

        @if ($datesWithObligations->isNotEmpty())
            <h3 class="sidebar-title">{{ __('messages.obligations.dates_with_obligations') }}</h3>
            <ul class="date-list">
                @foreach ($datesWithObligations as $obligationDate => $count)
                    <li>
                        <a href="{{ route('obligations.index', ['date' => $obligationDate]) }}"
                           class="date-link {{ $date === $obligationDate ? 'active' : '' }}">
                            <span>{{ \Carbon\Carbon::parse($obligationDate)->locale(app()->getLocale())->translatedFormat('M j, Y') }}</span>
                            <span class="date-count">{{ $count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </aside>

    <section class="card obligations-main">
        <div class="card-header">
            <h2>{{ \Carbon\Carbon::parse($date)->locale(app()->getLocale())->translatedFormat('l, j. F Y') }}</h2>
            <span class="badge badge-count">{{ __('messages.obligations.count', ['count' => $assignments->count()]) }}</span>
        </div>

        @if ($assignments->isEmpty())
            <p class="empty-state">{{ __('messages.obligations.empty') }}</p>
        @else
            <div class="obligation-list">
                @foreach ($assignments as $assignment)
                    <article class="obligation-item {{ $assignment->status === 'completed' ? 'completed' : '' }}">
                        <div class="obligation-header">
                            <h3>{{ $assignment->title }}</h3>
                            <span class="badge badge-{{ $assignment->status }}">{{ __('messages.status.' . $assignment->status) }}</span>
                        </div>
                        <p class="obligation-subject">{{ $assignment->subject->name }}</p>
                        @if ($assignment->description)
                            <p class="obligation-description">{{ $assignment->description }}</p>
                        @endif
                        <div class="obligation-footer">
                            <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-outline btn-sm">{{ __('messages.common.edit') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('date').addEventListener('change', function () {
        this.form.submit();
    });
</script>
@endpush
