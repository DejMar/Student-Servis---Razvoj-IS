<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.default_title')) - {{ __('messages.app_name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>
    <header class="header">
        <div class="container header-inner">
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="logo">
                <span class="logo-icon">📚</span>
                {{ __('messages.app_name') }}
            </a>

            <div class="language-switcher" aria-label="{{ __('messages.language.label') }}">
                <a href="{{ route('locale.switch', 'en') }}"
                   class="lang-link {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                <span class="lang-separator">|</span>
                <a href="{{ route('locale.switch', 'bs') }}"
                   class="lang-link {{ app()->getLocale() === 'bs' ? 'active' : '' }}">BS</a>
            </div>

            <a href="{{ route('documentation') }}" class="nav-link docs-link {{ request()->routeIs('documentation') ? 'active' : '' }}">{{ __('messages.nav.documentation') }}</a>

            @auth
                <nav class="nav">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">{{ __('messages.nav.dashboard') }}</a>
                    <a href="{{ route('subjects.index') }}" class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}">{{ __('messages.nav.subjects') }}</a>
                    <a href="{{ route('assignments.index') }}" class="nav-link {{ request()->routeIs('assignments.*') ? 'active' : '' }}">{{ __('messages.nav.assignments') }}</a>
                    <a href="{{ route('obligations.index') }}" class="nav-link {{ request()->routeIs('obligations.*') ? 'active' : '' }}">{{ __('messages.nav.by_date') }}</a>
                </nav>

                <div class="user-menu">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">{{ __('messages.nav.logout') }}</button>
                    </form>
                </div>
            @else
                <nav class="nav">
                    <a href="{{ route('login') }}" class="nav-link">{{ __('messages.nav.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">{{ __('messages.nav.register') }}</a>
                </nav>
            @endauth
        </div>
    </header>

    <main class="main">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} {{ __('messages.app_name') }} — {{ __('messages.app_tagline') }}</p>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
