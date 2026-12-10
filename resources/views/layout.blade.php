<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PinLocate')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('leaflet/leaflet.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    @yield('styles')
    <style>
        body { background-color: #0f172a; }
        .map-container { height: 420px; border-radius: .75rem; overflow: hidden; }
        .index-map { height: 420px; border-radius: .75rem; overflow: hidden; }
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            border: 1px solid var(--bs-border-color);
        }
        /* Toastr dark theme */
        .toast {
            background-color: #1e293b;
            color: #e2e8f0;
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.4);
        }
        .toast .toast-title { color: #f8fafc; font-weight: 600; }
        .toast .toast-message { color: #cbd5e1; }
        .toast-close-button { color: #94a3b8; text-shadow: none; opacity: 1; }
        .toast-close-button:hover { color: #fff; }
        .toast-success { border-left: 4px solid #22c55e; }
        .toast-error, .toast-danger { border-left: 4px solid #ef4444; }
        .toast-info { border-left: 4px solid #3b82f6; }
        .toast-warning { border-left: 4px solid #f59e0b; }
        .toast-success > .toast-progress { background-color: #22c55e; }
        .toast-error > .toast-progress, .toast-danger > .toast-progress { background-color: #ef4444; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    @include('partials.header')

    <main class="container flex-grow-1 pb-5">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            timeOut: 4000,
            extendedTimeOut: 1000,
            newestOnTop: true,
            preventDuplicates: true
        };
    </script>
    @yield('scripts')
    @if(session('success'))
        <script>toastr.success(@json(session('success')));</script>
    @endif
    @if(session('error'))
        <script>toastr.error(@json(session('error')));</script>
    @endif
</body>
</html>
