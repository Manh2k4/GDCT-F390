<!DOCTYPE html>
<html lang="vi" x-data="{ sidebarOpen: false }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GDCT - Hệ thống Giáo dục Chính trị</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- 1. jQuery (Load đầu tiên) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- 2. Bootstrap 5 JS Bundle (BẮT BUỘC ĐỂ MỞ MODAL) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- 3. Các plugin khác -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }

        .military-dark {
            background-color: #1a2e1a;
        }

        .military-accent {
            background-color: #243b24;
        }

        .military-gold {
            color: #b89d5f;
        }

        .bg-military-gold {
            background-color: #b89d5f;
        }

        .sidebar-item-active {
            background-color: #2a3d2a;
            border-left: 4px solid #b89d5f;
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden">

    <!-- Sidebar Component -->
    @include('canbo.partials.sidebar')

    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header Component -->
        @include('canbo.partials.header')

        <!-- Main Content Area -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-4 md:p-6">
            @yield('content')
        </main>

        <!-- Footer Component -->
        @include('canbo.partials.footer')
    </div>

    <!-- Alpine.js để điều khiển Mobile Sidebar -->
    <script src="//unpkg.com/alpinejs" defer></script>
    @stack('scripts')
</body>

</html>
