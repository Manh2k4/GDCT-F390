@php
    $level = $level ?? 0;
@endphp

<div x-data="{ open: {{ $level == 0 ? 'true' : 'false' }} }" class="category-node mb-2">

    <!-- HEADER DANH MỤC -->
    <div class="category-header shadow-sm rounded overflow-hidden">
        <button @click="open = !open" type="button"
            class="d-flex align-items-center justify-content-between w-100 border-0 py-2 px-3 text-white"
            :class="open ? 'header-active' : ''"
            style="background: {{ $level == 0 ? 'linear-gradient(90deg, #2E4732 0%, #4B5320 100%)' : '#5c6e5e' }};
                   font-size: {{ 1 - $level * 0.05 }}rem;">

            <div class="d-flex align-items-center">
                <i class="fas me-2" :class="open ? 'fa-folder-open' : 'fa-folder'"></i>

                <span class="fw-bold ms-2 text-uppercase">
                    {{ $level == 0 ? 'MỤC ' . ($index + 1) . ': ' : '' }}{{ $category->title }}
                </span>

                <span class="badge bg-light text-dark ms-2 rounded-pill x-small">
                    {{ $category->getTotalLessonsCount() }} Bài
                </span>
            </div>

            <i class="fas fa-chevron-right transition-all" :class="open ? 'rotate-90' : ''"></i>
        </button>
    </div>

    <!-- CONTENT -->
    <div x-show="open" x-transition class="category-content border-start ms-3 ps-2 mt-1">

        <!-- 1. DANH MỤC CON -->
        @if ($category->childrenRecursive->count() > 0)
            <div class="subcategory-list mt-2">
                @foreach ($category->childrenRecursive as $subIndex => $child)
                    @include('canbo.lessons._category_item', [
                        'category' => $child,
                        'level' => $level + 1,
                        'index' => $subIndex,
                    ])
                @endforeach
            </div>
        @endif

        <!-- 2. DANH SÁCH BÀI HỌC -->
        @if ($category->lessons->count() > 0)
            <div class="list-group list-group-flush rounded shadow-sm border mt-2 bg-white">

                @foreach ($category->lessons as $lesson)
                    <!-- 👇 mỗi lesson có scope riêng -->
                    <div x-data="{ openDetail: false }" class="list-group-item p-0 border-bottom">

                        <!-- ROW -->
                        <div class="d-flex align-items-center p-3 lesson-row">

                            <div class="flex-shrink-0 me-3">
                                <div class="bg-light text-success rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 35px; height: 35px;">
                                    <i class="fas fa-file-signature"></i>
                                </div>
                            </div>

                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold text-dark small">{{ $lesson->title }}</h6>
                                <span class="text-muted" style="font-size: 0.7rem;">
                                    <i class="far fa-calendar-alt"></i> {{ $lesson->updated_at->format('d/m/Y') }}
                                </span>
                            </div>

                            <div class="d-flex gap-2">
                                <!-- BUTTON DETAIL -->
                                <button @click="openDetail = !openDetail"
                                    class="btn btn-xs btn-outline-success rounded-pill px-3">
                                    Chi tiết
                                </button>

                                <!-- DROPDOWN -->
                                <div class="dropdown">
                                    <button class="btn btn-sm text-muted" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                        <li>
                                            <a class="dropdown-item small"
                                                href="{{ route('canbo.lessons.edit', $lesson->id) }}">
                                                <i class="fas fa-edit me-2 text-primary"></i> Sửa
                                            </a>
                                        </li>
                                        <li>
                                            <!-- Thay đổi thẻ <a> để kích hoạt form xóa -->
                                            <a class="dropdown-item small text-danger" href="javascript:void(0);"
                                                onclick="if(confirm('Bạn có chắc chắn muốn xóa bài giảng: {{ $lesson->title }}?')) { document.getElementById('delete-form-{{ $lesson->id }}').submit(); }">
                                                <i class="fas fa-trash me-2"></i> Xóa
                                            </a>

                                            <!-- Form xóa ẩn dưới mỗi Lesson -->
                                            <form id="delete-form-{{ $lesson->id }}"
                                                action="{{ route('canbo.lessons.destroy', $lesson->id) }}" method="POST"
                                                style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- DETAIL PANEL -->
                        <div x-show="openDetail" x-transition class="bg-light p-3 border-top">

                            <div class="row g-3">


                                <div class="col-md-5">
                                    <label class="fw-bold text-danger x-small text-uppercase">
                                        Tài liệu huấn luyện
                                    </label>

                                    <div class="d-grid gap-1">
                                        @forelse($lesson->mediaAssets as $media)
                                            <a href="{{ $media->file_url }}" target="_blank"
                                                class="text-decoration-none small p-2 bg-white rounded border d-flex align-items-center text-dark">

                                                <i class="fas fa-file-download text-muted me-2"></i>
                                                <span class="text-truncate">{{ $media->file_name }}</span>
                                            </a>
                                        @empty
                                            <span class="text-muted x-small italic">
                                                Chưa có tài liệu
                                            </span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @elseif($category->childrenRecursive->count() == 0)
            <div class="text-muted x-small p-3 text-center bg-white border rounded">
                Chưa có nội dung trong mục này
            </div>
        @endif
    </div>
</div>
<style>
    /* Viền của TinyMCE */
    .tox-tinymce {
        border: 1px solid #ced4da !important;
        border-radius: 8px !important;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, .075);
    }

    /* Đảm bảo khung soạn thảo không bị tràn trên Mobile */
    @media (max-width: 768px) {
        .tox-tinymce {
            height: 400px !important;
        }
    }

    /* Style cho nội dung tóm tắt */
    textarea[name="summary"] {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 10px;
    }
</style>
