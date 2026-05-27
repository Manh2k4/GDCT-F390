@extends('canbo.layouts.app')

@section('content')
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-900/50 border border-red-500 text-red-200 rounded-xl">
            <p class="font-bold mb-2">Vui lòng kiểm tra lại các lỗi sau:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 bg-orange-900/50 border border-orange-500 text-orange-200 rounded-xl">
            {{ session('error') }}
        </div>
    @endif
    <div class="min-h-screen bg-[#1a1a1a] p-6 text-white font-sans">
        <!-- Header Banner -->
        <div
            class="bg-[#1e2d1e] border-l-4 border-green-600 p-4 mb-6 rounded-lg flex justify-between items-center shadow-lg">
            <div>
                <h1 class="text-xl font-bold uppercase flex items-center">
                    <span class="mr-2">🛡️</span> QUẢN LÝ NGÂN HÀNG CÂU HỎI
                </h1>
                <p class="text-gray-400 text-sm">Hệ thống phân cấp chuyên đề huấn luyện</p>
            </div>
            <a href="{{ route('canbo.quizzes.create') }}"
                class="bg-[#1db954] hover:bg-green-600 text-white px-6 py-2 rounded-full font-bold uppercase flex items-center transition-all">
                <span class="mr-2 text-xl">+</span> Thêm bộ câu hỏi
            </a>
        </div>

        <!-- Danh sách đệ quy -->
        <div class="space-y-4">
            @foreach ($categories as $category)
                @include('canbo.quizzes.partials.category_item', ['category' => $category, 'level' => 1])
            @endforeach
        </div>
    </div>

    <script>
        function toggleAccordion(id) {
            const el = document.getElementById(id);
            const icon = document.getElementById('icon-' + id);
            if (el.classList.contains('hidden')) {
                el.classList.remove('hidden');
                if (icon) icon.classList.add('rotate-180');
            } else {
                el.classList.add('hidden');
                if (icon) icon.classList.remove('rotate-180');
            }
        }
    </script>
@endsection
