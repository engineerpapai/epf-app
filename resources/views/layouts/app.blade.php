<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/dashboard-theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    {{-- <button class="theme-toggle position-fixed top-0 end-0 m-3" onclick="toggleTheme()" title="Toggle dark/light mode">
        <span id="theme-icon">🌙</span>
    </button> --}}
    <div class="container-fluid p-0">
        @include('components.header-navbar')
        <div class="main-content" style="min-height:100vh;">
            <div class="py-3">
                @yield('content')
            </div>
        </div>
    </div>
    <script src="{{ asset('js/theme-toggle.js') }}"></script>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
