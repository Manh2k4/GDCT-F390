@php
    $hasChildren = $category->childrenRecursive && $category->childrenRecursive->count() > 0;
    $hasLessons = $category->lessons->count() > 0;
@endphp

<div class="card border-0 shadow-sm mb-3 overflow-hidden">
    <!-- Header của Danh mục (Mục lớn/Mục con) -->
    <div
        class="card-header border-0 {{ $level == 0 ? 'bg-[#3e4d39] text-white' : 'bg-gray-100 text-gray-800' }} py-2 px-3">
        <div class="d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold uppercase {{ $level == 0 ? 'small' : 'text-[11px]' }} tracking-wide">
                <i class="fas {{ $level == 0 ? 'fa-layer-group' : 'fa-folder-open' }} me-2 opacity-75"></i>
                {{ $category->title }}
            </h6>
            @if ($level == 0)
                <span class="badge bg-white text-dark text-[10px]">Cấp độ: {{ $level + 1 }}</span>
            @endif
        </div>
    </div>

    <div class="card-body p-0">
        <!-- Nếu có bài học trực thuộc mục này thì hiện Table -->
        @if ($hasLessons)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-[10px] uppercase text-muted">
                        <tr>
                            <th class="ps-4 py-2" style="width: 40%">Tên bài giảng</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Thành phần đã xem</th>
                            <th class="text-center">Điểm thi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($category->lessons as $lesson)
                            @php
                                $prog = $userProgress->get($lesson->id);
                                $quiz = $lesson->quizzes->first();
                                $submission = $quiz ? $userQuizzes->get($quiz->id) : null;
                                $parts = $prog ? $prog->completed_parts ?? [] : [];
                            @endphp
                            <tr class="lesson-row">
                                <td class="ps-4">
                                    <div class="fw-bold text-gray-700 text-[13px]">{{ $lesson->title }}</div>
                                </td>
                                <td class="text-center">
                                    @if ($prog && $prog->is_completed)
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill text-[10px]">
                                            <i class="fas fa-check-circle me-1"></i>Hoàn thành
                                        </span>
                                    @elseif($prog)
                                        <span
                                            class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill text-[10px]">
                                            <i class="fas fa-spinner fa-spin me-1"></i>Đang học
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border rounded-pill text-[10px]">Chưa
                                            học</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <span
                                            class="badge {{ in_array('video', $parts) ? 'bg-primary' : 'bg-light text-muted border' }} text-[9px]">VIDEO</span>
                                        <span
                                            class="badge {{ in_array('text', $parts) ? 'bg-primary' : 'bg-light text-muted border' }} text-[9px]">VĂN
                                            BẢN</span>
                                        <span
                                            class="badge {{ in_array('quiz', $parts) ? 'bg-primary' : 'bg-light text-muted border' }} text-[9px]">THI</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if ($submission)
                                        <div
                                            class="fw-bold {{ $submission->is_passed ? 'text-success' : 'text-danger' }} text-[13px]">
                                            {{ number_format($submission->score, 1) }}
                                            <i
                                                class="fas {{ $submission->is_passed ? 'fa-certificate' : 'fa-circle-xmark' }} ms-1"></i>
                                        </div>
                                    @elseif($quiz)
                                        <span class="text-muted small italic text-[11px]">Chưa làm</span>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Đệ quy: Nếu có mục con, tiếp tục gọi lại file này -->
        @if ($hasChildren)
            <div class="p-2 {{ $hasLessons ? 'bg-gray-50 border-top' : '' }}">
                @foreach ($category->childrenRecursive as $child)
                    @include('canbo.progress._category_item', [
                        'category' => $child,
                        'level' => $level + 1,
                    ])
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
    .bg-success-subtle {
        background-color: #e6f4ea;
    }

    .bg-warning-subtle {
        background-color: #fef7e0;
    }

    .text-gray-700 {
        color: #374151;
    }

    .lesson-row:hover {
        background-color: #fdfdfd;
    }
</style>
