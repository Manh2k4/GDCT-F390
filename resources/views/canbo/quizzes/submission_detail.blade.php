@extends('canbo.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
            <div>
                <h1 class="h4 mb-1 text-gray-800 fw-bold text-uppercase">Phân tích chi tiết bài làm</h1>
                <p class="text-muted small mb-0">Hệ thống đối chiếu đáp án: <span
                        class="fw-bold text-dark">{{ $submission->quiz->title }}</span></p>
            </div>
            <a href="{{ route('canbo.quizzes.history') }}"
                class="btn btn-outline-secondary btn-sm px-3 rounded-pill shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>

        <div class="row items-start">
            <!-- CỘT TRÁI: THÔNG TIN TỔNG QUAN (Sticky) -->
            <div class="col-lg-4 sticky-top" style="top: 20px; z-index: 10;">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-dark text-white py-3">
                        <h6 class="m-0 fw-bold small uppercase italic"><i class="fas fa-user-circle me-2"></i>Chiến sĩ thực
                            hiện</h6>
                    </div>
                    <div class="card-body bg-light/30">
                        <div class="text-center mb-4">
                            <div class="bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-3 border border-2 border-emerald-500"
                                style="width: 70px; height: 70px;">
                                <i class="fas fa-user-shield fa-2xl text-emerald-600"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">{{ $submission->user->full_name }}</h5>
                            <p class="text-muted small mb-0">Mã QN: <span
                                    class="text-dark fw-bold">{{ $submission->user->military_id }}</span></p>
                            <span
                                class="badge bg-emerald-100 text-emerald-700 border border-emerald-200 uppercase mt-2 px-3">
                                {{ $submission->user->unit->unit_name ?? 'Không rõ đơn vị' }}
                            </span>
                        </div>

                        <div class="space-y-2 text-sm border-top pt-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Trạng thái:</span>
                                <span class="fw-bold {{ $submission->is_passed ? 'text-success' : 'text-danger' }}">
                                    {{ $submission->is_passed ? 'ĐẠT YÊU CẦU' : 'KHÔNG ĐẠT' }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Thời gian làm:</span>
                                <span class="fw-bold">{{ floor($submission->time_spent / 60) }} phút
                                    {{ $submission->time_spent % 60 }} giây</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Thời điểm nộp:</span>
                                <span class="fw-bold">{{ $submission->completed_at->format('H:i d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Điểm số -->
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden shadow-lg">
                    <div class="card-body p-0">
                        <div
                            class="p-4 text-center {{ $submission->is_passed ? 'bg-success text-white' : 'bg-danger text-white' }}">
                            <p class="text-uppercase small mb-1 fw-bold opacity-75">Điểm kết quả</p>
                            <h1 class="display-3 fw-black mb-0">{{ number_format($submission->score, 1) }}</h1>
                            <p class="mb-0 small">Đúng {{ $submission->correct_answers }} /
                                {{ $submission->total_questions }} câu</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CỘT PHẢI: CHI TIẾT ĐÁP ÁN -->
            <div class="col-lg-8">
                <h6 class="fw-bold text-uppercase text-muted mb-3 italic small">
                    <i class="fas fa-list-ol me-2"></i>Bảng đối chiếu câu hỏi & đáp án
                </h6>

                @forelse ($submission->details as $index => $detail)
                    @php
                        $question = $detail->question;
                        $selectedId = $detail->selected_option_id;
                        $isCorrectSubmission = $detail->is_right; // Dựa trên field is_right trong SubmissionDetail
                    @endphp

                    <div
                        class="card shadow-sm border-0 rounded-4 mb-4 border-start border-5 {{ $isCorrectSubmission ? 'border-success' : 'border-danger' }}">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span
                                    class="badge {{ $isCorrectSubmission ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-2 uppercase shadow-sm"
                                    style="font-size: 10px;">
                                    <i class="fas {{ $isCorrectSubmission ? 'fa-check' : 'fa-times' }} me-1"></i>
                                    Câu hỏi {{ $index + 1 }}:
                                    {{ $isCorrectSubmission ? 'Chiến sĩ làm đúng' : 'Chiến sĩ làm sai' }}
                                </span>
                            </div>

                            <!-- Nội dung câu hỏi -->
                            <h6 class="fw-bold text-dark mb-4 leading-relaxed">
                                {{ $question->question_text }}
                            </h6>

                            <!-- Danh sách các lựa chọn -->
                            <div class="row g-2">
                                @foreach ($question->options as $option)
                                    @php
                                        $isThisCorrect = $option->is_correct;
                                        $isThisSelected = $option->id == $selectedId;

                                        // Xác định màu sắc khung
                                        $cardClass = 'bg-white border-gray-200 opacity-75'; // Mặc định
                                        if ($isThisCorrect) {
                                            $cardClass =
                                                'bg-success-subtle border-success text-success fw-bold shadow-sm';
                                        }
                                        if ($isThisSelected && !$isThisCorrect) {
                                            $cardClass = 'bg-danger-subtle border-danger text-danger fw-bold';
                                        }
                                    @endphp

                                    <div class="col-12">
                                        <div class="p-3 border-2 rounded-3 d-flex justify-content-between align-items-center transition-all {{ $cardClass }}"
                                            style="border-style: solid;">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    @if ($isThisSelected)
                                                        <i
                                                            class="fas {{ $isThisCorrect ? 'fa-check-circle' : 'fa-times-circle' }} fa-lg"></i>
                                                    @elseif($isThisCorrect)
                                                        <i class="fas fa-check-circle fa-lg"></i>
                                                    @else
                                                        <i class="far fa-circle fa-lg opacity-25"></i>
                                                    @endif
                                                </div>
                                                <span class="small">{{ $option->option_text }}</span>
                                            </div>

                                            <div class="flex-shrink-0 ms-2">
                                                @if ($isThisCorrect && $isThisSelected)
                                                    <span class="badge bg-success uppercase" style="font-size: 9px;">Đúng
                                                        tuyệt đối</span>
                                                @elseif($isThisCorrect)
                                                    <span
                                                        class="badge bg-white text-success border border-success uppercase"
                                                        style="font-size: 9px;">Đáp án đúng</span>
                                                @elseif($isThisSelected)
                                                    <span class="badge bg-danger uppercase" style="font-size: 9px;">Chiến sĩ
                                                        đã chọn</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>
                            <h5 class="fw-bold">Không tìm thấy chi tiết câu hỏi</h5>
                            <p class="text-muted">Có thể dữ liệu bài làm này chưa được ghi nhận chi tiết đáp án.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        .bg-dark {
            background-color: #1a2e1a !important;
        }

        .bg-success-subtle {
            background-color: #e8f5e9 !important;
        }

        .bg-danger-subtle {
            background-color: #ffebee !important;
        }

        .fw-black {
            font-weight: 900;
        }

        .rounded-4 {
            border-radius: 1.2rem !important;
        }

        /* Hiệu ứng nổi bật khung đáp án */
        .border-2 {
            border-width: 2px !important;
        }

        @media (min-width: 992px) {
            .sticky-top {
                position: sticky;
                top: 20px;
            }
        }
    </style>
@endsection
