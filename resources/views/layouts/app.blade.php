<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pinky E-Commerce')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- FilePond CSS -->
    <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">

    @stack('styles')
    <style>
        /* Pagination Styling */
        .pagination {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .pagination .page-link {
            color: #a34b56;
            border-color: #e1939b;
        }

        .pagination .page-link:hover {
            color: #7d3941;
            background-color: #f9e6eb;
            border-color: #a34b56;
        }

        .pagination .page-item.active .page-link {
            background-color: #a34b56;
            border-color: #a34b56;
            color: white;
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #fff;
            border-color: #dee2e6;
            cursor: not-allowed;
        }

        /* Theme-colored Buttons */
        .btn-primary {
            background-color: #a34b56;
            border-color: #a34b56;
            color: white;
        }

        .btn-primary:hover {
            background-color: #7d3941;
            border-color: #7d3941;
            color: white;
        }

        .btn-outline-primary {
            color: #a34b56;
            border-color: #a34b56;
        }

        .btn-outline-primary:hover {
            background-color: #a34b56;
            border-color: #a34b56;
            color: white;
        }

        .btn-success {
            background-color: #a34b56;
            border-color: #a34b56;
            color: white;
        }

        .btn-success:hover {
            background-color: #7d3941;
            border-color: #7d3941;
            color: white;
        }

        .btn-warning {
            background-color: #e37580;
            border-color: #e37580;
            color: white;
        }

        .btn-warning:hover {
            background-color: #ce8890;
            border-color: #ce8890;
            color: white;
        }

        .btn-danger {
            background-color: #d9534f;
            border-color: #d9534f;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c9302c;
            border-color: #c9302c;
            color: white;
        }

        .btn-outline-secondary {
            color: #a34b56;
            border-color: #e1939b;
        }

        .btn-outline-secondary:hover {
            background-color: #e1939b;
            border-color: #e1939b;
            color: white;
        }

        /* Theme-colored Badges */
        .badge.bg-success {
            background-color: #a34b56 !important;
        }

        .badge.bg-warning {
            background-color: #e37580 !important;
        }

        .badge.bg-danger {
            background-color: #d9534f !important;
        }

        .badge.bg-info {
            background-color: #ce8890 !important;
        }

        .badge.bg-secondary {
            background-color: #e1939b !important;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            width: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            height: auto;
        }

        main {
            flex: 1;
            overflow-x: hidden;
            width: 100%;
        }
    </style>
</head>

<body>
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- FilePond JS -->
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>
    <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
    <script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
    <script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
    <!-- FilePond Initialization -->
    <script src="{{ asset('js/filepond-init.js') }}"></script>
    <!-- SweetAlert Toast Notifications -->
    @include('components.sweetalert-toast')
    @stack('scripts')
    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/69457642d081fb19808a927f/1jcrlbtj3';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->
</body>

</html>