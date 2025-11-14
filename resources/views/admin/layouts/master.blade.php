<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    {{-- CSS --}}
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>

    {{-- Header --}}
    @include('admin.layouts.header')

    <div class="d-flex flex-column flex-lg-row pt-5 mt-2 position-relative">

        {{-- Sidebar --}}
        @include('admin.layouts.sidebar')

        {{-- Nội dung trang --}}
        <main class="flex-grow-1 p-3 p-lg-4 w-100">
            <div id="admin-content-container">
                @yield('content')
            </div>
        </main>

    </div>

    <div id="overlayPlaceholder"></div>

    {{-- Footer --}}
    @include('admin.layouts.footer')

    <!-- Bootstrap 5 JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
    @stack('scripts')
</body>

</html>