<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}?v={{ time() }}">

    {{-- CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    {{-- Page-specific CSS --}}
    @stack('styles')
</head>
<body>

<div class="container-scroller">

    {{-- Header --}}
    @include('Admin.partials.header')

    <div class="container-fluid page-body-wrapper">

        {{-- Sidebar --}}
        @include('Admin.partials.sidebar')

        <div class="main-panel">

            <div class="content-wrapper">
                @yield('content')
            </div>

            {{-- Footer --}}
            @include('Admin.partials.footer')

        </div>

    </div>

</div>

{{-- ================= JS ORDER (IMPORTANT) ================= --}}

<!-- 1. jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- 2. Vendor JS (Bootstrap + theme plugins) -->
<script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>

<!-- 3. SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- 4. jQuery Validate (ONLY ONCE HERE) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<!-- 5. Template JS -->
<script src="{{ asset('assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/js/misc.js') }}"></script>

{{-- Page-specific scripts --}}
@stack('scripts')

</body>
</html>