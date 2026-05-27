@extends('canbo.layouts.app')

@section('content')
    <div class="min-h-screen bg-[#121212] p-4 lg:p-8 text-gray-200">
        <form action="{{ route('canbo.quizzes.saveAll') }}" method="POST" enctype="multipart/form-data" id="quiz-form">
            @csrf
            <input type="hidden" name="quiz_id" value="{{ $quiz->id ?? '' }}">

            <!-- Header cố định khi scroll -->
            <div
                class="sticky top-0 z-50 bg-[#1a1a1a]/90 backdrop-blur shadow-xl p-4 mb-6 rounded-2xl border border-gray-800 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <span class="bg-green-600 p-2 rounded-lg mr-3 text-sm">📝</span>
                        {{ isset($quiz) ? 'CHỈNH SỬA BỘ ĐỀ' : 'SOẠN THẢO BỘ ĐỀ MỚI' }}
                    </h2>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('canbo.quizzes.index') }}"
                        class="px-6 py-2 rounded-xl border border-gray-700 hover:bg-gray-800 transition">Hủy</a>
                    <button type="submit"
                        class="px-8 py-2 bg-green-600 hover:bg-green-500 text-white font-bold rounded-xl shadow-lg shadow-green-900/20 transition">LƯU
                        TOÀN BỘ</button>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-8">
                <!-- Cột trái: Thông tin chung -->
                <div class="col-span-12 lg:col-span-4 space-y-6">
                    <div class="bg-[#1a1a1a] p-6 rounded-2xl border border-gray-800">
                        <h3
                            class="text-green-500 font-bold mb-6 border-b border-gray-800 pb-2 uppercase text-sm tracking-widest">
                            Thông tin cơ bản</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Tên bài kiểm tra</label>
                                <input type="text" name="title" value="{{ old('title', $quiz->title ?? '') }}" required
                                    class="w-full bg-[#0f0f0f] border border-gray-800 rounded-xl px-4 py-3 focus:border-green-600 outline-none transition">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Thuộc Bài giảng</label>
                                <select name="lesson_id" required
                                    class="w-full bg-[#0f0f0f] border border-gray-800 rounded-xl px-4 py-3 focus:border-green-600 outline-none">
                                    <option value="">-- Chọn bài giảng --</option>
                                    @foreach ($categories as $cat)
                                        <optgroup label="{{ $cat->title_show }}">
                                            @foreach ($cat->lessons as $lesson)
                                                <option value="{{ $lesson->id }}"
                                                    {{ old('lesson_id', $quiz->lesson_id ?? '') == $lesson->id ? 'selected' : '' }}>
                                                    |-- {{ $lesson->title }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Thời gian
                                        (Phút)</label>
                                    <input type="number" name="time_limit"
                                        value="{{ old('time_limit', $quiz->time_limit ?? 30) }}"
                                        class="w-full bg-[#0f0f0f] border border-gray-800 rounded-xl px-4 py-3 focus:border-green-600">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Điểm đạt</label>
                                    <input type="number" name="passing_score"
                                        value="{{ old('passing_score', $quiz->passing_score ?? 5) }}"
                                        class="w-full bg-[#0f0f0f] border border-gray-800 rounded-xl px-4 py-3 focus:border-green-600">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-900/20 border border-blue-800 p-4 rounded-xl">
                        <p class="text-xs text-blue-400">💡 Mẹo: Bạn có thể thêm nhiều câu hỏi cùng lúc. Đừng quên tích vào
                            ô tròn để chọn đáp án đúng.</p>
                    </div>
                </div>

                <!-- Cột phải: Danh sách câu hỏi -->
                <div class="col-span-12 lg:col-span-8 space-y-6" id="question-container">
                    @php
                        $questions = isset($quiz) ? $quiz->questions : [null];
                    @endphp

                    @foreach ($questions as $qIndex => $question)
                        <div class="question-card bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 relative group transition-all"
                            data-index="{{ $qIndex }}">
                            <div class="flex justify-between items-start mb-6">
                                <span
                                    class="bg-gray-800 px-4 py-1 rounded-full text-xs font-bold text-green-500 uppercase">Câu
                                    hỏi #<span class="q-number">{{ $qIndex + 1 }}</span></span>
                                <button type="button"
                                    class="text-gray-600 hover:text-red-500 remove-question {{ count($questions) == 1 ? 'hidden' : '' }}">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>

                            <input type="hidden" name="questions[{{ $qIndex }}][id]"
                                value="{{ $question->id ?? '' }}">

                            <div class="grid grid-cols-12 gap-6">
                                <div class="col-span-12 md:col-span-8">
                                    <textarea name="questions[{{ $qIndex }}][text]" placeholder="Nhập nội dung câu hỏi..." required
                                        class="w-full bg-[#0f0f0f] border border-gray-800 rounded-xl px-4 py-3 h-32 focus:border-green-600 outline-none">{{ $question->question_text ?? '' }}</textarea>
                                </div>
                                <div class="col-span-12 md:col-span-4">
                                    <div
                                        class="border-2 border-dashed border-gray-800 rounded-xl h-32 flex flex-col items-center justify-center relative overflow-hidden group/img">
                                        @if (isset($question->image_url))
                                            <img src="{{ $question->image_url }}"
                                                class="absolute inset-0 w-full h-full object-cover">
                                            <input type="hidden" name="questions[{{ $qIndex }}][old_image]"
                                                value="{{ $question->image_url }}">
                                        @endif
                                        <span class="text-[10px] text-gray-600 uppercase font-bold z-10">Ảnh minh họa</span>
                                        <input type="file" name="questions[{{ $qIndex }}][image]"
                                            class="absolute inset-0 opacity-0 cursor-pointer z-20">
                                    </div>
                                </div>
                            </div>

                            <!-- Danh sách đáp án -->
                            <div class="mt-6 space-y-3 option-container">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Các phương án trả
                                    lời</label>

                                @php
                                    $options = isset($question) ? $question->options : [null, null, null, null];
                                @endphp

                                @foreach ($options as $oIndex => $option)
                                    <div class="flex items-center space-x-3 group/opt">
                                        <input type="hidden"
                                            name="questions[{{ $qIndex }}][options][{{ $oIndex }}][id]"
                                            value="{{ $option->id ?? '' }}">

                                        <div class="relative">
                                            <input type="radio" name="questions[{{ $qIndex }}][correct]"
                                                value="{{ $oIndex }}"
                                                {{ isset($option) && $option->is_correct ? 'checked' : '' }}
                                                class="w-6 h-6 appearance-none border-2 border-gray-700 rounded-full checked:bg-green-600 checked:border-green-600 transition cursor-pointer">
                                            <input type="hidden"
                                                name="questions[{{ $qIndex }}][options][{{ $oIndex }}][is_correct]"
                                                class="is-correct-val"
                                                value="{{ isset($option) && $option->is_correct ? 1 : 0 }}">
                                        </div>

                                        <input type="text"
                                            name="questions[{{ $qIndex }}][options][{{ $oIndex }}][text]"
                                            value="{{ $option->option_text ?? '' }}"
                                            placeholder="Đáp án {{ $oIndex + 1 }}"
                                            class="flex-1 bg-[#0f0f0f] border border-gray-800 rounded-lg px-4 py-2 text-sm focus:border-green-600 outline-none">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <button type="button" id="add-question"
                        class="w-full py-4 border-2 border-dashed border-gray-800 rounded-2xl text-gray-500 font-bold hover:border-green-600 hover:text-green-600 transition">
                        + THÊM CÂU HỎI MỚI
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Template cho JS (Hidden) -->
    <template id="question-template">
        <div class="question-card bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 relative animate-fade-in"
            data-index="__INDEX__">
            <div class="flex justify-between items-start mb-6">
                <span class="bg-gray-800 px-4 py-1 rounded-full text-xs font-bold text-green-500 uppercase">Câu hỏi #<span
                        class="q-number">__NUMBER__</span></span>
                <button type="button" class="text-gray-600 hover:text-red-500 remove-question">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg>
                </button>
            </div>
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 md:col-span-8">
                    <textarea name="questions[__INDEX__][text]" placeholder="Nhập nội dung câu hỏi..." required
                        class="w-full bg-[#0f0f0f] border border-gray-800 rounded-xl px-4 py-3 h-32 focus:border-green-600 outline-none"></textarea>
                </div>
                <div class="col-span-12 md:col-span-4">
                    <div
                        class="border-2 border-dashed border-gray-800 rounded-xl h-32 flex flex-col items-center justify-center relative overflow-hidden">
                        <span class="text-[10px] text-gray-600 uppercase font-bold">Ảnh minh họa</span>
                        <input type="file" name="questions[__INDEX__][image]"
                            class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                </div>
            </div>
            <div class="mt-6 space-y-3 option-container">
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Các phương án trả lời</label>
                @for ($i = 0; $i < 4; $i++)
                    <div class="flex items-center space-x-3">
                        <input type="radio" name="questions[__INDEX__][correct]" value="{{ $i }}"
                            {{ $i == 0 ? 'checked' : '' }}
                            class="w-6 h-6 appearance-none border-2 border-gray-700 rounded-full checked:bg-green-600 transition cursor-pointer">
                        <input type="hidden" name="questions[__INDEX__][options][{{ $i }}][is_correct]"
                            class="is-correct-val" value="{{ $i == 0 ? 1 : 0 }}">
                        <input type="text" name="questions[__INDEX__][options][{{ $i }}][text]"
                            placeholder="Đáp án {{ $i + 1 }}"
                            class="flex-1 bg-[#0f0f0f] border border-gray-800 rounded-lg px-4 py-2 text-sm focus:border-green-600 outline-none">
                    </div>
                @endfor
            </div>
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('question-container');
            const addButton = document.getElementById('add-question');
            const template = document.getElementById('question-template').innerHTML;

            // Thêm câu hỏi
            addButton.addEventListener('click', () => {
                const index = container.querySelectorAll('.question-card').length;
                const html = template.replace(/__INDEX__/g, index).replace(/__NUMBER__/g, index + 1);
                addButton.insertAdjacentHTML('beforebegin', html);
                updateRemoveButtons();
            });

            // Xóa câu hỏi
            container.addEventListener('click', (e) => {
                if (e.target.closest('.remove-question')) {
                    e.target.closest('.question-card').remove();
                    reorderQuestions();
                    updateRemoveButtons();
                }
            });

            // Xử lý logic chọn đáp án đúng (Radio -> Hidden Input 0/1)
            container.addEventListener('change', (e) => {
                if (e.target.type === 'radio') {
                    const card = e.target.closest('.question-card');
                    card.querySelectorAll('.is-correct-val').forEach(input => input.value = 0);
                    e.target.nextElementSibling.value = 1;
                }
            });

            function reorderQuestions() {
                container.querySelectorAll('.question-card').forEach((card, i) => {
                    card.querySelector('.q-number').innerText = i + 1;
                    // Cập nhật lại thuộc tính name nếu cần xử lý chặt chẽ hơn ở backend
                });
            }

            function updateRemoveButtons() {
                const btns = container.querySelectorAll('.remove-question');
                btns.forEach(btn => btn.classList.toggle('hidden', btns.length === 1));
            }
        });
    </script>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.4s ease-out forwards;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
@endsection
