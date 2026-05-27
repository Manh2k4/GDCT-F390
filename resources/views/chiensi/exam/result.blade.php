@extends('chiensi.layouts.app')

@section('content')
    <div class="p-2 md:p-6 bg-gray-50 min-h-screen">
        <!-- Header: Kết quả tổng quan -->
        <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-gray-100 mb-8 overflow-hidden relative">
            <div class="absolute top-0 right-0 p-10 opacity-5">
                <i class="fa-solid fa-award text-9xl text-emerald-900"></i>
            </div>

            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-center md:text-left">
                    <h4 class="text-[10px] font-black text-emerald-700 uppercase tracking-[0.3em] mb-2">Kết quả kiểm tra</h4>
                    <h1 class="text-2xl font-black text-gray-800 uppercase mb-4">{{ $result->quiz->title }}</h1>
                    <div class="flex flex-wrap items-center gap-4 text-xs text-gray-500 font-bold">
                        <span><i class="fa-regular fa-clock mr-2"></i>{{ floor($result->time_spent / 60) }} phút
                            {{ $result->time_spent % 60 }} giây</span>
                        <span><i
                                class="fa-regular fa-calendar-check mr-2"></i>{{ $result->completed_at->format('H:i - d/m/Y') }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <div class="text-center">
                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Điểm số</p>
                        <div class="text-5xl font-black {{ $result->is_passed ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ number_format($result->score, 1) }}
                        </div>
                    </div>
                    <div class="h-16 w-[1px] bg-gray-100"></div>
                    <div class="text-center">
                        @if ($result->is_passed)
                            <div
                                class="bg-emerald-600 text-white px-6 py-3 rounded-2xl font-black uppercase tracking-widest shadow-lg shadow-emerald-200">
                                <i class="fa-solid fa-check-double mr-2"></i> ĐẠT
                            </div>
                        @else
                            <div
                                class="bg-red-500 text-white px-6 py-3 rounded-2xl font-black uppercase tracking-widest shadow-lg shadow-red-200">
                                <i class="fa-solid fa-xmark mr-2"></i> KHÔNG ĐẠT
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột nội dung -->
        <div class="grid grid-cols-12 gap-6">
            <!-- DANH SÁCH CÂU HỎI & SO SÁNH -->
            <div class="col-span-12 lg:col-span-8 space-y-6">
                <h3 class="font-black text-gray-400 uppercase text-xs tracking-widest italic ml-4">Chi tiết đáp án</h3>

                @foreach ($result->details as $index => $detail)
                    <div
                        class="bg-white rounded-3xl p-6 border {{ $detail->is_right ? 'border-emerald-100' : 'border-red-100' }} shadow-sm">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm flex-shrink-0 {{ $detail->is_right ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 mb-6 leading-relaxed">
                                    {{ $detail->question->question_text }}</h4>

                                <!-- Options Comparison -->
                                <div class="grid gap-3">
                                    @foreach ($detail->question->options as $option)
                                        @php
                                            $isUserSelected = $detail->selected_option_id == $option->id;
                                            $isCorrect = $option->is_correct;

                                            $bgClass = 'bg-gray-50 border-transparent text-gray-500';
                                            if ($isUserSelected && $isCorrect) {
                                                $bgClass =
                                                    'bg-emerald-50 border-emerald-500 text-emerald-900 ring-2 ring-emerald-100';
                                            }
                                            if ($isUserSelected && !$isCorrect) {
                                                $bgClass = 'bg-red-50 border-red-400 text-red-900';
                                            }
                                            if (!$isUserSelected && $isCorrect) {
                                                $bgClass =
                                                    'bg-emerald-50 border-emerald-200 text-emerald-700 border-dashed';
                                            }
                                        @endphp

                                        <div
                                            class="flex items-center p-4 border-2 rounded-2xl transition-all {{ $bgClass }}">
                                            <div
                                                class="w-6 h-6 rounded-full border-2 flex items-center justify-center mr-4 text-[10px] font-black border-current">
                                                {{ chr(65 + $loop->index) }}
                                            </div>
                                            <span class="text-sm font-semibold flex-1">{{ $option->option_text }}</span>

                                            @if ($isUserSelected && $isCorrect)
                                                <i class="fa-solid fa-circle-check text-emerald-600 ml-2"></i>
                                            @elseif($isUserSelected && !$isCorrect)
                                                <span
                                                    class="text-[9px] font-black uppercase bg-red-200 text-red-700 px-2 py-1 rounded-md ml-2">Sai</span>
                                            @elseif($isCorrect)
                                                <span
                                                    class="text-[9px] font-black uppercase bg-emerald-200 text-emerald-700 px-2 py-1 rounded-md ml-2">Đáp
                                                    án đúng</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- SIDEBAR THỐNG KÊ NHANH -->
            <div class="col-span-12 lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
                    <h3 class="font-black text-gray-800 uppercase text-xs tracking-widest mb-6">Thống kê tỷ lệ</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-end">
                            <span class="text-xs font-bold text-gray-400 uppercase">Câu trả lời đúng</span>
                            <span
                                class="text-lg font-black text-emerald-600">{{ $result->correct_answers }}/{{ $result->total_questions }}</span>
                        </div>
                        <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-600 transition-all duration-1000"
                                style="width: {{ ($result->correct_answers / $result->total_questions) * 100 }}%"></div>
                        </div>

                        <div class="pt-6 grid grid-cols-2 gap-4">
                            <div class="p-4 bg-gray-50 rounded-2xl text-center">
                                <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Số câu sai</p>
                                <p class="text-xl font-black text-red-500">
                                    {{ $result->total_questions - $result->correct_answers }}</p>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-2xl text-center">
                                <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Tỷ lệ</p>
                                <p class="text-xl font-black text-gray-700">
                                    {{ round(($result->correct_answers / $result->total_questions) * 100) }}%</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 space-y-3">
                        <a href="{{ route('chiensi.exam.show', $result->quiz_id) }}"
                            class="block w-full bg-emerald-800 hover:bg-emerald-900 text-white text-center py-4 rounded-2xl font-black uppercase text-xs transition shadow-lg shadow-emerald-100">
                            Làm lại bài thi
                        </a>
                        <a href="{{ route('chiensi.exam.index') }}"
                            class="block w-full border-2 border-gray-100 hover:bg-gray-50 text-gray-500 text-center py-4 rounded-2xl font-black uppercase text-xs transition">
                            Về danh sách bộ đề
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
