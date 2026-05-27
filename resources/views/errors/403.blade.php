<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Truy cập bị từ chối - 403</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .bg-military {
            background-color: #3e4d39;
        }
    </style>
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen p-6">

    <div class="max-w-md w-full text-center">
        <!-- Icon Cảnh báo -->
        <div class="relative mb-8">
            <div class="mx-auto w-32 h-32 bg-red-100 rounded-full flex items-center justify-center animate-pulse">
                <i class="fa-solid fa-shield-halved text-5xl text-red-600"></i>
            </div>
            <div class="absolute top-0 right-1/4">
                <i class="fa-solid fa-lock text-2xl text-military"></i>
            </div>
        </div>

        <!-- Thông báo -->
        <h1 class="text-7xl font-black text-military mb-2">403</h1>
        <h2 class="text-2xl font-bold text-gray-800 mb-4 uppercase tracking-wide">Truy cập bị hạn chế</h2>

        <p class="text-gray-600 mb-8 leading-relaxed">
            Rất tiếc, tài khoản của bạn không có đủ thẩm quyền để truy cập vào khu vực này.
            <br>
            <span class="font-semibold text-red-500">
                {{ $exception->getMessage() ?: 'Hành động này bị nghiêm cấm.' }}
            </span>
        </p>

        <!-- Nút điều hướng -->
        <div class="flex flex-col gap-3">
            <button onclick="window.history.back()"
                class="flex items-center justify-center gap-2 bg-military text-white py-3 px-6 rounded-xl font-bold hover:opacity-90 transition-all shadow-lg">
                <i class="fa-solid fa-arrow-left"></i>
                QUAY LẠI TRANG TRƯỚC
            </button>

            <a href="{{ auth()->check() ? (auth()->user()->isChienSi() ? route('chiensi.dashboard') : route('canbo.dashboard')) : '/' }}"
                class="flex items-center justify-center gap-2 bg-white text-military border-2 border-military py-3 px-6 rounded-xl font-bold hover:bg-gray-50 transition-all">
                <i class="fa-solid fa-house"></i>
                VỀ TRANG CHỦ
            </a>
        </div>

        <!-- Footer -->
        <div class="mt-12 text-gray-400 text-sm uppercase tracking-widest font-semibold">
            Hệ thống Giáo dục Chính trị Điện tử
        </div>
    </div>

</body>

</html>
