<!DOCTYPE html>
<html lang="vi" x-data="{ sidebarOpen: false }" translate="no">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GDCT-390 - Hệ thống Giáo dục Chính trị</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5;
        }

        .military-sidebar {
            background-color: #112611;
        }

        .active-tab {
            border-bottom: 3px solid #166534;
            color: #166534;
            font-weight: 700;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #112611;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #2d4d2d;
            border-radius: 10px;
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden">

    @include('chiensi.partials.sidebar')

    <div class="flex-1 flex flex-col overflow-hidden">
        @include('chiensi.partials.header')

        <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 lg:p-6">
            @yield('content')
        </main>

        @include('chiensi.partials.footer')
    </div>

    @stack('scripts')
</body>

</html>
