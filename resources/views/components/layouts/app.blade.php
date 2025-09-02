<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'NURTW' }}</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/dashboard1.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <x-sidebar />

        <!-- Main content area -->
        <div class="main">
            <!-- Header -->
            <x-header />

            <!-- Page Content -->
            <main class="content px-3 py-4">
               {{-- Alert component --}}
                <x-alert />
                {{ $slot }}
            </main>
        </div>
    </div>


    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js must load before dashboard.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Now your custom script -->
    <script src="{{ asset('js/dashboard.js') }}"></script>



</body>
</html>
