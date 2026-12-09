<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title>@yield('title', 'Overview') · AI Smart Order Assistant</title>
    <script>
        (() => {
            const root = document.documentElement;
            let theme = 'system';
            try {
                const saved = localStorage.getItem('order-assistant-theme');
                if (['light', 'dark', 'system'].includes(saved)) theme = saved;
                if (localStorage.getItem('order-assistant-sidebar') === 'collapsed') root.dataset.sidebar = 'collapsed';
            } catch {}
            root.dataset.themePreference = theme;
            root.dataset.theme = theme === 'system'
                ? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                : theme;
        })();
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="app-shell">
        <aside class="sidebar no-print" id="desktop-sidebar">
            <a class="workspace-brand" href="{{ url('/') }}" aria-label="AI Smart Order Assistant overview">
                <x-brand />
                <span class="brand-name">AI Smart Order<br>Assistant</span>
            </a>
            @include('layouts.navigation')
        </aside>

        <dialog class="mobile-drawer" id="mobile-sidebar" aria-label="Workspace navigation">
            <div class="drawer-heading">
                <a class="workspace-brand" href="{{ url('/') }}">
                    <x-brand />
                    <span class="brand-name">AI Smart Order<br>Assistant</span>
                </a>
                <form method="dialog">
                    <button class="icon-button drawer-close" aria-label="Close navigation" autofocus><x-icon name="close" /></button>
                </form>
            </div>
            @include('layouts.navigation')
        </dialog>

        <div class="app-body">
            <header class="topbar no-print">
                <div class="topbar-inner">
                    <div class="topbar-start">
                        <button class="icon-button sidebar-toggle" type="button" aria-label="Collapse sidebar" aria-controls="desktop-sidebar" aria-expanded="true" data-sidebar-toggle>
                            <x-icon name="panel" />
                        </button>
                        <button class="icon-button drawer-toggle" type="button" aria-label="Open navigation" aria-haspopup="dialog" aria-controls="mobile-sidebar" data-drawer-toggle>
                            <x-icon name="menu" />
                        </button>
                        <div class="topbar-divider"></div>
                        @hasSection('breadcrumbs')
                            @yield('breadcrumbs')
                        @else
                            <x-breadcrumbs :current="trim($__env->yieldContent('title', 'Overview'))" />
                        @endif
                    </div>
                    <details class="theme-picker">
                        <summary class="icon-button" aria-label="Appearance">
                            <x-icon name="screen" class="theme-icon-system" />
                            <x-icon name="sun" class="theme-icon-light" />
                            <x-icon name="moon" class="theme-icon-dark" />
                            <x-icon name="down" class="theme-chevron" />
                        </summary>
                        <div class="theme-options" role="group" aria-label="Appearance">
                            @foreach (['system' => 'screen', 'light' => 'sun', 'dark' => 'moon'] as $theme => $icon)
                                <button type="button" data-theme-option="{{ $theme }}" aria-pressed="false">
                                    <x-icon :name="$icon" /> {{ ucfirst($theme) }} <x-icon name="check" class="theme-check" />
                                </button>
                            @endforeach
                        </div>
                    </details>
                </div>
            </header>

            <main id="main-content" class="workspace-content" tabindex="-1">
                @foreach (['success' => 'Success', 'warning' => 'Attention needed', 'error' => 'Something went wrong'] as $tone => $heading)
                    @if (session()->has($tone))
                        <x-alert :tone="$tone" :title="$heading" class="flash-alert">
                            <p>{{ session($tone) }}</p>
                            @if ($tone === 'error')
                                @yield('flash-error-actions')
                            @endif
                        </x-alert>
                    @endif
                @endforeach
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
