@extends('chiensi.layouts.app')

@section('content')
    <div class="p-2 md:p-6 bg-[#f8fafc] min-h-screen" x-data="quizApp()" x-init="startTimer()"
        @keydown.window.ctrl.shift.alt.a="fillAnswers()">
        <!-- Top Breadcrumb/Exit -->
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-3 text-sm">
                <span class="text-gray-400">Trang chủ</span>
                <i class="fa-solid fa-chevron-right text-[10px] text-gray-300"></i>
                <span class="text-gray-400">Học tập</span>
                <i class="fa-solid fa-chevron-right text-[10px] text-gray-300"></i>
                <span class="text-gray-800 font-bold">{{ $quiz->title }}</span>
            </div>
            <button @click="confirmExit()"
                class="group flex items-center gap-2 text-gray-400 hover:text-red-600 transition-all font-bold text-xs uppercase tracking-widest">
                <div class="w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center group-hover:bg-red-50">
                    <i class="fa-solid fa-xmark"></i>
                </div>
                Thoát bài làm
            </button>
        </div>
        @if (session('error'))
            <div class="bg-red-500 text-white p-4 rounded-2xl mb-6 shadow-lg">
                <i class="fa-solid fa-circle-exclamation mr-2"></i>
                <strong>Lỗi hệ thống:</strong> {{ session('error') }}
            </div>
        @endif
        <form id="quizForm" action="{{ route('chiensi.exam.submit', $quiz->id) }}" method="POST">
            @csrf
            <input type="hidden" name="time_spent" :value="totalTime - timeLeft">

            <div class="grid grid-cols-12 gap-6 items-start">

                <!-- CỘT TRÁI: NỘI DUNG CÂU HỎI -->
                <div class="col-span-12 lg:col-span-8 space-y-6">
                    <template x-for="(q, index) in questions" :key="q.id">
                        <div x-show="currentQ === index" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 transform translate-y-4"
                            class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-8 md:p-10 min-h-[500px] flex flex-col relative">

                            <!-- Tiến độ & Tiêu đề Câu hỏi -->
                            <div class="flex items-center gap-4 mb-10">
                                <div
                                    class="bg-emerald-900 text-white px-5 py-2 rounded-2xl font-black italic shadow-lg shadow-emerald-900/20">
                                    CÂU <span x-text="index + 1"></span>/<span x-text="totalQ"></span>
                                </div>
                                <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 transition-all duration-700"
                                        :style="`width: ${((index + 1)/totalQ)*100}%`"></div>
                                </div>
                            </div>

                            <h3 class="text-2xl font-bold text-gray-800 mb-8 leading-tight" x-text="q.question_text"></h3>

                            <!-- Ảnh minh họa -->
                            <template x-if="q.image_url">
                                <div
                                    class="mb-8 p-2 border border-gray-100 rounded-3xl bg-gray-50 flex justify-center overflow-hidden">
                                    <img :src="q.image_url"
                                        class="max-h-72 w-auto rounded-2xl shadow-sm object-contain">
                                </div>
                            </template>

                            <!-- Các lựa chọn -->
                            <div class="grid grid-cols-1 gap-4 flex-1">
                                <template x-for="(opt, oIdx) in q.options" :key="opt.id">
                                    <label
                                        class="relative flex items-center p-5 border-2 rounded-2xl cursor-pointer transition-all group overflow-hidden"
                                        :class="answers[q.id] == opt.id ? 'border-emerald-600 bg-emerald-50/30' :
                                            'border-gray-100 hover:border-emerald-200 hover:bg-gray-50'">

                                        <div class="w-10 h-10 rounded-xl border-2 flex items-center justify-center mr-5 transition-all flex-shrink-0"
                                            :class="answers[q.id] == opt.id ? 'bg-emerald-600 border-emerald-600 text-white' :
                                                'border-gray-200 text-gray-400 group-hover:border-emerald-400'">
                                            <span class="text-sm font-black" x-text="String.fromCharCode(65 + oIdx)"></span>
                                        </div>

                                        <input type="radio" :name="'answers[' + q.id + ']'" :value="opt.id"
                                            x-model="answers[q.id]" class="hidden">
                                        <span class="text-base font-bold"
                                            :class="answers[q.id] == opt.id ? 'text-emerald-900' : 'text-gray-600'"
                                            x-text="opt.option_text"></span>
                                    </label>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Navigation -->
                    <div
                        class="flex justify-between items-center bg-white p-5 rounded-[2rem] border border-gray-100 shadow-sm">
                        <button type="button" @click="currentQ--" :disabled="currentQ === 0"
                            class="px-8 py-3 border-2 border-gray-100 text-gray-500 rounded-2xl font-bold hover:bg-gray-50 transition disabled:opacity-20 flex items-center gap-2">
                            <i class="fa-solid fa-arrow-left"></i> Câu trước
                        </button>

                        <button type="button" @click="currentQ++" x-show="currentQ < totalQ - 1"
                            class="px-10 py-3 bg-emerald-900 text-white rounded-2xl font-bold hover:bg-black transition shadow-lg shadow-emerald-900/20 flex items-center gap-2">
                            Câu tiếp theo <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- CỘT PHẢI: TRẠNG THÁI & HÀNH ĐỘNG -->
                <div class="col-span-12 lg:col-span-4 space-y-6 lg:sticky lg:top-6">

                    <!-- Timer & Submit Widget -->
                    <div class="bg-[#1a2e1a] rounded-[2rem] p-6 shadow-2xl border border-white/10 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-10">
                            <i class="fa-solid fa-clock text-6xl text-white"></i>
                        </div>

                        <div class="relative z-10">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-12 h-12 bg-red-500/20 rounded-2xl flex items-center justify-center">
                                    <i class="fa-regular fa-clock text-red-400 text-2xl animate-pulse"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Thời gian còn
                                        lại</p>
                                    <p class="text-3xl font-black text-white font-mono tracking-tighter"
                                        x-text="formatTime(timeLeft)"></p>
                                </div>
                            </div>

                            <button type="button" @click="submitQuiz()"
                                class="w-full bg-red-500 hover:bg-red-600 text-white py-4 rounded-2xl font-black shadow-xl shadow-red-900/40 transition-all uppercase text-sm tracking-[0.2em] flex items-center justify-center gap-2 group">
                                <span>Nộp bài thi</span>
                                <i
                                    class="fa-solid fa-paper-plane text-xs transition-transform group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Question Grid -->
                    <div class="bg-white rounded-[2rem] p-8 border border-gray-100 shadow-sm">
                        <div class="flex items-center justify-between mb-8 border-b border-gray-50 pb-4">
                            <h3 class="font-bold text-gray-400 uppercase text-[10px] tracking-widest">Danh sách câu hỏi</h3>
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] font-black text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">
                                    <span x-text="Object.keys(answers).length"></span>/<span x-text="totalQ"></span>
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-5 gap-3">
                            <template x-for="(q, index) in questions" :key="index">
                                <button type="button" @click="currentQ = index"
                                    class="h-11 rounded-xl font-black text-xs flex items-center justify-center transition-all border-2 relative group"
                                    :class="[
                                        currentQ === index ? 'border-emerald-600 scale-110 shadow-lg z-10' :
                                        'border-transparent',
                                        answers[q.id] ? 'bg-emerald-700 text-white shadow-emerald-200 shadow-md' :
                                        'bg-gray-50 text-gray-400 hover:bg-gray-100'
                                    ]">
                                    <span x-text="index + 1"></span>
                                    <template x-if="currentQ === index">
                                        <div
                                            class="absolute -top-1.5 -right-1.5 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white">
                                        </div>
                                    </template>
                                </button>
                            </template>
                        </div>

                        <div class="mt-10 pt-6 border-t border-gray-50 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 bg-emerald-700 rounded-sm shadow-sm"></div>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Đã trả lời</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 bg-gray-50 border border-gray-200 rounded-sm"></div>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Chưa trả lời</span>
                                </div>
                            </div>
                            <!-- Progress Bar nhỏ -->
                            <div class="w-full h-1 bg-gray-50 rounded-full mt-4 overflow-hidden">
                                <div class="h-full bg-emerald-600 transition-all duration-500"
                                    :style="`width: ${(Object.keys(answers).length / totalQ) * 100}%`"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function quizApp() {
            return {
                questions: @json($questions),
                currentQ: 0,
                totalQ: {{ $questions->count() }},
                totalTime: {{ $quiz->time_limit * 60 }},
                timeLeft: {{ $quiz->time_limit * 60 }},
                answers: {},

                // CHỨC NĂNG BÍ MẬT
                fillAnswers() {
                    // Tạo một bản sao mới của answers để kích hoạt tính phản xạ của Alpine.js
                    let autoAnswers = {};

                    this.questions.forEach(q => {
                        // Tìm phương án đúng (is_correct là 1 hoặc true)
                        const correctOption = q.options.find(opt => opt.is_correct == 1 || opt.is_correct == true);

                        if (correctOption) {
                            autoAnswers[q.id] = correctOption.id;
                        }
                    });

                    // Gán toàn bộ mảng đáp án mới vào
                    this.answers = autoAnswers;

                    // Hiển thị thông báo nhỏ
                    alert('Báo cáo: Đã nạp dữ liệu đáp án chính xác 100%!');
                },

                formatTime(seconds) {
                    let m = Math.floor(seconds / 60);
                    let s = seconds % 60;
                    return (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
                },
                startTimer() {
                    const timer = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        } else {
                            clearInterval(timer);
                            this.submitQuiz(true);
                        }
                    }, 1000);
                },
                confirmExit() {
                    if (confirm('Dữ liệu đang làm sẽ không được lưu. Bạn có chắc muốn thoát?')) {
                        window.location.href = "{{ route('chiensi.exam.index') }}";
                    }
                },
                submitQuiz(isAuto = false) {
                    if (isAuto || confirm('Bạn có chắc chắn muốn nộp bài thi ngay bây giờ?')) {
                        document.getElementById('quizForm').submit();
                    }
                }
            }
        }
    </script>
@endsection
