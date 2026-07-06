@extends('layouts.app')

@section('title', __('documentation.title'))

@push('head')
    <link rel="stylesheet" href="{{ asset('css/docs.css') }}">
@endpush

@section('content')
<div class="docs-page">
    <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="docs-back">← {{ __('documentation.back') }}</a>

    <h1>{{ __('documentation.heading') }}</h1>
    <p class="docs-lead">{{ __('documentation.lead') }}</p>

    <nav class="docs-toc">
        <h2>{{ __('documentation.toc_title') }}</h2>
        <ol>
            @foreach (__('documentation.toc') as $item)
                <li><a href="#{{ $item['id'] }}">{{ $item['label'] }}</a></li>
            @endforeach
        </ol>
    </nav>

    {{-- 1. Overview --}}
    <section class="docs-section" id="overview">
        <h2>{{ __('documentation.overview.title') }}</h2>
        <p>{!! __('documentation.overview.intro') !!}</p>
        <ul>
            @foreach (__('documentation.overview.features') as $feature)
                <li>{!! $feature !!}</li>
            @endforeach
        </ul>
        <div class="note">{!! __('documentation.overview.note') !!}</div>
    </section>

    {{-- 2. Tech Stack --}}
    <section class="docs-section" id="tech-stack">
        <h2>{{ __('documentation.tech_stack.title') }}</h2>
        <p>
            <span class="badge-tech">PHP 8.2+</span>
            <span class="badge-tech">Laravel 13</span>
            <span class="badge-tech">MySQL 8</span>
            <span class="badge-tech">HTML5</span>
            <span class="badge-tech">CSS3</span>
            <span class="badge-tech">JavaScript</span>
            <span class="badge-tech">Blade</span>
        </p>
        @php $techTable = __('documentation.tech_stack.table'); @endphp
        <table class="docs-table">
            <thead><tr>@foreach ($techTable['headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($techTable['rows'] as $row)
                    <tr>@foreach ($row as $cell)<td>{!! str_contains($cell, 'public/') ? '<span class="inline-code">' . e($cell) . '</span>' : e($cell) !!}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    </section>

    {{-- 3. Architecture --}}
    <section class="docs-section" id="architecture">
        <h2>{{ __('documentation.architecture.title') }}</h2>
        <p>{!! __('documentation.architecture.intro') !!}</p>
        @php $archTable = __('documentation.architecture.table'); @endphp
        <table class="docs-table">
            <thead><tr>@foreach ($archTable['headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($archTable['rows'] as $row)
                    <tr>
                        <td>{!! $row[0] !!}</td>
                        <td><span class="inline-code">{{ $row[1] }}</span></td>
                        <td>{{ $row[2] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <h3>{{ __('documentation.architecture.layers_title') }}</h3>
        <ul>
            @foreach (__('documentation.architecture.layers') as $layer)
                <li>{!! preg_replace('/(\w+\/[\w\/\.]+)/', '<span class="inline-code">$1</span>', $layer) !!}</li>
            @endforeach
        </ul>
    </section>

    {{-- 4. Request Flow --}}
    <section class="docs-section" id="request-flow">
        <h2>{{ __('documentation.request_flow.title') }}</h2>
        <p>{{ __('documentation.request_flow.intro') }}</p>
        <div class="diagram">{{ __('documentation.request_flow.diagram') }}</div>
        <h3>{{ __('documentation.request_flow.example_title') }}</h3>
        <ol>
            @foreach (__('documentation.request_flow.steps') as $step)
                <li>{!! preg_replace('/(GET \/[\w\/]+|auth|SetLocale|AssignmentController@index|assignments\.index|layouts\.app)/', '<span class="inline-code">$1</span>', e($step)) !!}</li>
            @endforeach
        </ol>
    </section>

    {{-- 5. Project Structure --}}
    <section class="docs-section" id="project-structure">
        <h2>{{ __('documentation.project_structure.title') }}</h2>
        <pre><code>Student Servis/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── SubjectController.php
│   │   │   ├── AssignmentController.php
│   │   │   ├── ObligationController.php
│   │   │   ├── LocaleController.php
│   │   │   ├── DocumentationController.php
│   │   │   └── HomeController.php
│   │   └── Middleware/
│   │       └── SetLocale.php
│   └── Models/
│       ├── User.php
│       ├── Subject.php
│       └── Assignment.php
├── database/
│   ├── migrations/
│   └── schema.sql
├── lang/
│   ├── en/  (messages.php, documentation.php)
│   └── bs/  (messages.php, documentation.php, validation.php)
├── public/
│   ├── css/app.css, docs.css
│   ├── js/app.js
│   └── index.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── documentation.blade.php
│   ├── home.blade.php, dashboard.blade.php
│   ├── auth/, subjects/, assignments/, obligations/
├── routes/web.php
├── .env
└── composer.json</code></pre>
    </section>

    {{-- 6. Database --}}
    @php $db = __('documentation.database'); @endphp
    <section class="docs-section" id="database">
        <h2>{{ $db['title'] }}</h2>
        <p>{!! $db['intro'] !!}</p>
        <div class="diagram">{{ $db['diagram'] }}</div>

        @foreach (['users', 'subjects', 'assignments'] as $table)
            <h3>{{ $db[$table . '_title'] }}</h3>
            <p>{!! preg_replace('/\b(id|user_id|subject_id)\b/', '<span class="inline-code">$1</span>', $db[$table . '_desc']) !!}</p>
            <table class="docs-table">
                <thead><tr>@foreach ($db['col_headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
                <tbody>
                    @foreach ($db[$table . '_cols'] as $col)
                        <tr><td><span class="inline-code">{{ $col[0] }}</span></td><td>{{ $col[1] }}</td><td>{{ $col[2] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <h3>{{ $db['cascade_title'] }}</h3>
        <ul>@foreach ($db['cascade'] as $item)<li>{!! $item !!}</li>@endforeach</ul>
    </section>

    {{-- 7. Routes --}}
    @php $routes = __('documentation.routes'); @endphp
    <section class="docs-section" id="routes">
        <h2>{{ $routes['title'] }}</h2>
        <p>{!! preg_replace('/routes\/web\.php/', '<span class="inline-code">routes/web.php</span>', $routes['intro']) !!}</p>
        <table class="docs-table">
            <thead><tr>@foreach ($routes['table_headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($routes['table_rows'] as $row)
                    <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
        <h3>{{ $routes['middleware_title'] }}</h3>
        <ul>
            @foreach ($routes['middleware'] as $mw)
                <li>{!! preg_replace("/session\('locale'\)/", "<span class=\"inline-code\">session('locale')</span>", $mw) !!}</li>
            @endforeach
        </ul>
    </section>

    {{-- 8. Controllers --}}
    @php $ctrl = __('documentation.controllers'); @endphp
    <section class="docs-section" id="controllers">
        <h2>{{ $ctrl['title'] }}</h2>
        <table class="docs-table">
            <thead><tr>@foreach ($ctrl['table_headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($ctrl['table_rows'] as $row)
                    <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
        <h3>{{ $ctrl['validation_title'] }}</h3>
        <p>{{ $ctrl['validation_desc'] }}</p>
        <pre><code>$validated = $request->validate([
    'name'        => ['required', 'string', 'max:255'],
    'code'        => ['nullable', 'string', 'max:20'],
    'description' => ['nullable', 'string', 'max:1000'],
]);</code></pre>
    </section>

    {{-- 9. Models --}}
    @php $models = __('documentation.models'); @endphp
    <section class="docs-section" id="models">
        <h2>{{ $models['title'] }}</h2>
        <div class="diagram">{{ $models['diagram'] }}</div>
        <table class="docs-table">
            <thead><tr>@foreach ($models['table_headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($models['table_rows'] as $row)
                    <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
        <h3>{{ $models['constants_title'] }}</h3>
        <pre><code>Assignment::STATUS_PENDING   = 'pending'
Assignment::STATUS_COMPLETED = 'completed'</code></pre>
        <p>{!! preg_replace('/isOverdue\(\)/', '<span class="inline-code">isOverdue()</span>', $models['overdue_desc']) !!}</p>
    </section>

    {{-- 10. Views --}}
    @php $views = __('documentation.views'); @endphp
    <section class="docs-section" id="views">
        <h2>{{ $views['title'] }}</h2>
        <p>{!! preg_replace('/layouts\/app\.blade\.php/', '<span class="inline-code">layouts/app.blade.php</span>', $views['intro']) !!}</p>
        <ul>@foreach ($views['layout_features'] as $f)<li>{{ $f }}</li>@endforeach</ul>
        <table class="docs-table">
            <thead><tr>@foreach ($views['table_headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($views['table_rows'] as $row)
                    <tr><td><span class="inline-code">{{ $row[0] }}</span></td><td>{{ $row[1] }}</td></tr>
                @endforeach
            </tbody>
        </table>
        <p><span class="inline-code">{{ $views['i18n_note'] }}</span></p>
    </section>

    {{-- 11. Auth --}}
    @php $auth = __('documentation.auth'); @endphp
    <section class="docs-section" id="auth">
        <h2>{{ $auth['title'] }}</h2>
        <h3>{{ $auth['auth_title'] }}</h3>
        <ul>@foreach ($auth['auth_items'] as $item)<li>{{ $item }}</li>@endforeach</ul>
        <h3>{{ $auth['authz_title'] }}</h3>
        <p>{{ $auth['authz_desc'] }}</p>
        <pre><code>// SubjectController — only owner can edit/delete
abort_unless($subject->user_id === Auth::id(), 403);

// AssignmentController — only assignments of user's subjects
Assignment::whereHas('subject', fn ($q) => $q->where('user_id', Auth::id()))</code></pre>
    </section>

    {{-- 12. Localization --}}
    @php $loc = __('documentation.localization'); @endphp
    <section class="docs-section" id="localization">
        <h2>{{ $loc['title'] }}</h2>
        <p>{{ $loc['intro'] }}</p>
        <table class="docs-table">
            <thead><tr>@foreach ($loc['table_headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($loc['table_rows'] as $row)
                    <tr><td><span class="inline-code">{{ $row[0] }}</span></td><td>{{ $row[1] }}</td></tr>
                @endforeach
            </tbody>
        </table>
        <h3>{{ $loc['how_title'] }}</h3>
        <ol>
            @foreach ($loc['how_steps'] as $step)
                <li>{!! preg_replace('/(GET \/locale\/\{locale\}|SetLocale)/', '<span class="inline-code">$1</span>', e($step)) !!}</li>
            @endforeach
        </ol>
    </section>

    {{-- 13. Frontend --}}
    @php $fe = __('documentation.frontend'); @endphp
    <section class="docs-section" id="frontend">
        <h2>{{ $fe['title'] }}</h2>
        <h3>{{ $fe['css_title'] }}</h3>
        <ul>@foreach ($fe['css_items'] as $item)<li>{{ $item }}</li>@endforeach</ul>
        <h3>{{ $fe['js_title'] }}</h3>
        <ul>@foreach ($fe['js_items'] as $item)<li>{!! $item !!}</li>@endforeach</ul>
    </section>

    {{-- 14. Setup --}}
    @php $setup = __('documentation.setup'); @endphp
    <section class="docs-section" id="setup">
        <h2>{{ $setup['title'] }}</h2>
        <h3>{{ $setup['requirements_title'] }}</h3>
        <p>{{ $setup['requirements'] }}</p>
        <h3>{{ $setup['install_title'] }}</h3>
        <pre><code># 1. Install dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Set MySQL credentials in .env
DB_CONNECTION=mysql
DB_DATABASE=student_servis
DB_USERNAME=root
DB_PASSWORD=

# 4. Create database and run migrations
mysql -u root -e "CREATE DATABASE student_servis;"
php artisan migrate

# 5. Start development server
php artisan serve
# → http://localhost:8000</code></pre>
        <h3>{{ $setup['dbeaver_title'] }}</h3>
        <table class="docs-table">
            <thead><tr>@foreach ($setup['dbeaver_headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($setup['dbeaver_rows'] as $row)
                    <tr><td>{{ $row[0] }}</td><td>{{ $row[1] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <p class="docs-footer">{{ __('documentation.footer') }} &copy; {{ date('Y') }}</p>
</div>
@endsection
