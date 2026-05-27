@extends('chiensi.layouts.app')

@section('content')
    <div class="p-2 md:p-4 min-h-screen bg-gray-50/50">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight uppercase">Lịch sử làm bài kiểm tra</h1>
                <p class="text-gray-500 text-sm mt-1">Hệ thống ghi nhận kết quả huấn luyện của Chiến sĩ</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button
                    class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-all shadow-sm">
                    <i class="fa-solid fa-file-export text-emerald-700"></i>
                    Xuất báo cáo cá nhân
                </button>
            </div>
        </div>

        <!-- Stats Grid (Dữ liệu thật từ $stats) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-5">
                <div
                    class="w-14 h-14 rounded-full flex items-center justify-center text-emerald-600 bg-emerald-50 border border-emerald-100">
                    <i class="fa-solid fa-clipboard-list text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Tổng số bài đã làm</p>
                    <p class="text-2xl font-black text-gray-800">{{ $stats['total'] }} <span
                            class="text-sm font-normal text-gray-500 lowercase">bài</span></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-5">
                <div
                    class="w-14 h-14 rounded-full flex items-center justify-center text-blue-600 bg-blue-50 border border-blue-100">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Số bài đạt (Tỷ lệ)</p>
                    <p class="text-2xl font-black text-gray-800">{{ $stats['passed'] }} <span
                            class="text-sm font-normal text-gray-500 lowercase">bài ({{ $stats['pass_rate'] }}%)</span></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-5">
                <div
                    class="w-14 h-14 rounded-full flex items-center justify-center text-yellow-600 bg-yellow-50 border border-yellow-100">
                    <i class="fa-solid fa-star text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Điểm trung bình</p>
                    <p class="text-2xl font-black text-gray-800">{{ $stats['avg_score'] }} <span
                            class="text-sm font-normal text-gray-500">/ 10</span></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-5">
                <div
                    class="w-14 h-14 rounded-full flex items-center justify-center text-red-600 bg-red-50 border border-red-100">
                    <i class="fa-solid fa-circle-xmark text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Số bài không đạt</p>
                    <p class="text-2xl font-black text-gray-800">{{ $stats['failed'] }} <span
                            class="text-sm font-normal text-gray-500 lowercase">bài</span></p>
                </div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/80 border-b border-gray-100">
                            <th class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest">STT</th>
                            <th class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest">Bộ đề bài
                                tập</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">
                                Thời gian làm</th>
                            <th class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest">Ngày nộp
                            </th>
                            <th class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest">Điểm số
                            </th>
                            <th
                                class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">
                                Kết quả</th>
                            <th
                                class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">
                                Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($submissions as $index => $sub)
                            <tr class="hover:bg-emerald-50/30 transition-all group">
                                <td class="px-6 py-4 text-xs text-gray-400 font-bold">
                                    {{ ($submissions->currentPage() - 1) * $submissions->perPage() + $index + 1 }}
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-gray-800 mb-0.5 line-clamp-1">{{ $sub->quiz->title }}
                                    </p>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="text-[9px] font-black text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded uppercase tracking-tighter">
                                            {{ $sub->quiz->lesson->category->title ?? 'Chuyên mục' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="text-xs font-mono font-bold text-gray-600 bg-gray-100 px-2 py-1 rounded-lg">
                                        {{ floor($sub->time_spent / 60) }}p {{ $sub->time_spent % 60 }}s
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 font-medium">
                                    {{ $sub->completed_at->format('d/m/Y') }}
                                    <p class="text-[10px] text-gray-400">{{ $sub->completed_at->format('H:i') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span
                                            class="text-sm font-black {{ $sub->is_passed ? 'text-emerald-600' : 'text-red-500' }}">
                                            {{ number_format($sub->score, 1) }} / 10
                                        </span>
                                        <span class="text-[9px] text-gray-400 font-bold uppercase">Đúng
                                            {{ $sub->correct_answers }}/{{ $sub->total_questions }} câu</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($sub->is_passed)
                                        <div
                                            class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-700 text-[10px] px-3 py-1 rounded-full font-black uppercase tracking-wider border border-emerald-200">
                                            <i class="fa-solid fa-check-double"></i> ĐẠT
                                        </div>
                                    @else
                                        <div
                                            class="inline-flex items-center gap-1.5 bg-red-50 text-red-500 text-[10px] px-3 py-1 rounded-full font-black uppercase tracking-wider border border-red-100">
                                            <i class="fa-solid fa-xmark"></i> KHÔNG ĐẠT
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('chiensi.exam.result', $sub->id) }}"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-xl border border-gray-200 text-gray-400 hover:text-emerald-700 hover:border-emerald-700 hover:bg-emerald-50 transition-all shadow-sm">
                                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fa-solid fa-folder-open text-5xl text-gray-200 mb-4"></i>
                                        <p class="text-gray-400 font-bold uppercase text-xs tracking-widest">Chưa có dữ liệu
                                            làm bài</p>
                                        <a href="{{ route('chiensi.exam.index') }}"
                                            class="mt-4 text-emerald-700 font-bold text-sm underline">Đi đến trang kiểm tra
                                            ngay</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination (Sử dụng phân trang mặc định của Laravel + Tailwind) -->
            <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-100">
                {{ $submissions->links() }}
            </div>
        </div>
    </div>
@endsection
