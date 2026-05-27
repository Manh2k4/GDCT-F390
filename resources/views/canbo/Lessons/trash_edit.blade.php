@extends('canbo.layouts.app')

@section('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        :root {
            --army-green: #2E4732;
            --army-dark: #1e2f21;
        }

        /* Tối ưu khung TinyMCE */
        .tox-tinymce {
            border: 1px solid #dee2e6 !important;
            border-radius: 10px !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .card-military {
            border: none;
            border-top: 5px solid var(--army-green);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            font-size: 0.95rem;
            margin-bottom: 0.6rem;
            color: #333;
        }

        @media (min-width: 992px) {
            .sticky-top-card {
                position: sticky;
                top: 20px;
            }
        }

        /* Hiệu ứng hover cho nút xóa file */
        .text-danger.hover-zoom:hover {
            transform: scale(1.2);
            transition: all 0.2s;
        }
    </style>
@endsection

@section('content')
    <div class="p-6 bg-slate-50 min-h-screen" id="edit-lesson-app">
        <!-- Breadcrumb & Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <nav class="flex text-slate-500 text-sm mb-2">
                    <a href="{{ route('canbo.lessons.index') }}" class="hover:text-indigo-600 transition">Bài giảng</a>
                    <span class="mx-2">/</span>
                    <span class="text-slate-800 font-medium">Chỉnh sửa</span>
                </nav>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Cập nhật bài giảng</h1>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('canbo.lessons.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 font-bold hover:bg-slate-50 transition flex items-center">
                    <i data-lucide="arrow-left" class="w-5 h-5 mr-2"></i> Quay lại
                </a>
                <button form="editLessonForm" type="submit" id="btnSubmit"
                    class="px-8 py-2.5 rounded-xl bg-indigo-600 text-white font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition flex items-center">
                    <i data-lucide="save" class="w-5 h-5 mr-2"></i> Lưu thay đổi
                </button>
            </div>
        </div>

        <form id="editLessonForm" enctype="multipart/form-data">
            <input type="hidden" name="id" value="{{ $lesson->id }}">

            <div class="grid grid-cols-12 gap-8">
                <!-- Left: Main Info -->
                <div class="col-span-12 lg:col-span-8 space-y-6">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 space-y-6">
                        <h2 class="text-lg font-bold text-slate-800 flex items-center">
                            <span class="w-1.5 h-6 bg-indigo-600 rounded-full mr-3"></span> Nội dung cơ bản
                        </h2>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Tiêu đề bài giảng</label>
                            <input type="text" name="title" value="{{ $lesson->title }}" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition text-lg font-medium">
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Danh mục</label>
                                <input list="categoryList" name="category"
                                    value="{{ $lesson->category->id ?? $lesson->category->title }}"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-50 outline-none transition">
                                <datalist id="categoryList">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Thứ tự hiển thị</label>
                                <input type="number" name="order_index" value="{{ $lesson->order_index }}"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-50 outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Tóm tắt (Key Takeaways)</label>
                            <textarea name="summary" rows="3"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-50 outline-none transition">{{ $lesson->summary }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Nội dung chi tiết</label>
                            <div id="editor" class="h-96 bg-white rounded-xl"></div>
                            <!-- Trường ẩn để lưu HTML từ Quill -->
                            <textarea name="content_text" id="content_text" class="hidden">{!! $lesson->content_text !!}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Right: Media & Status -->
                <div class="col-span-12 lg:col-span-4 space-y-6">
                    <!-- Tài liệu hiện tại -->
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center">
                            <i data-lucide="paperclip" class="w-5 h-5 mr-2 text-indigo-500"></i> Tài liệu hiện tại
                        </h2>
                        <div id="existingMediaContainer" class="space-y-3">
                            @foreach ($lesson->mediaAssets as $media)
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-2xl border border-slate-100 group"
                                    id="media-item-{{ $media->id }}">
                                    <div class="flex items-center space-x-3 overflow-hidden">
                                        <input type="hidden" name="media_ids[]" value="{{ $media->id }}">
                                        <div class="p-2 bg-white rounded-lg text-indigo-600 shadow-sm">
                                            <i data-lucide="{{ $media->file_type == 'VIDEO' ? 'video' : 'file-text' }}"
                                                class="w-4 h-4"></i>
                                        </div>
                                        <div class="truncate">
                                            <p class="text-xs font-bold text-slate-700 truncate">{{ $media->file_name }}
                                            </p>
                                            <p class="text-[10px] text-slate-400 uppercase">{{ $media->file_type }}</p>
                                        </div>
                                    </div>
                                    <button type="button" onclick="removeExistingMedia({{ $media->id }})"
                                        class="p-2 text-slate-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tải lên thêm -->
                    <div class="bg-indigo-900 p-6 rounded-3xl shadow-xl text-white">
                        <h2 class="text-lg font-bold mb-4 flex items-center">
                            <i data-lucide="upload" class="w-5 h-5 mr-2"></i> Tải lên tài liệu mới
                        </h2>
                        <div
                            class="border-2 border-dashed border-indigo-400/50 rounded-2xl p-4 text-center hover:bg-indigo-800 transition relative cursor-pointer">
                            <input type="file" id="fileInput" name="files[]" multiple
                                class="absolute inset-0 opacity-0 cursor-pointer">
                            <i data-lucide="plus-circle" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                            <p class="text-xs font-medium opacity-70">Nhấp để thêm file (Max 50MB)</p>
                        </div>
                        <div id="newFilesList" class="mt-4 space-y-2">
                            <!-- New files preview here -->
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Styles & Scripts -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
                    lucide.createIcons();

                    // 1. Initialize Quill with existing content
                    const quill = new Quill('#editor', {
                        theme: 'snow',
                        modules: {
                            toolbar: [
                                [{
                                    'header': [1, 2, false]
                                }],
                                ['bold', 'italic', 'underline'],
                                [{
                                    'list': 'ordered'
                                }, {
                                    'list': 'bullet'
                                }],
                                ['image', 'link'],
                                ['clean']
                            ]
                        }
                    });

                    // Set content từ textarea ẩn (chứa HTML gốc)
                    const initialContent = document.getElementById('content_text').value;
                    quill.root.innerHTML = initialContent;

                    // 2. File Selection Handler (New files)
                    const fileInput = document.getElementById('fileInput');
                    const newFilesList = document.getElementById('newFilesList');
                    let pendingFiles = [];

                    fileInput.addEventListener('change', (e) => {
                        Array.from(e.target.files).forEach(file => {
                            pendingFiles.push(file);
                            const fileId = Math.random().toString(36).substring(7);
                            const html = `
                                    <div class="flex items-center justify-between p-2 bg-indigo-800/50 rounded-xl text-white text-xs" id="new-file-${fileId}">
                                        <span class="truncate pr-4">${file.name}</span>
                                        <button type="button" onclick="removeNewFile('${fileId}')" class="text-indigo-300 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
                                    </div>
                                `;
                            newFilesList.insertAdjacentHTML('beforeend', html);
                        });
                        lucide.createIcons();
                    });

                    window.removeNewFile = (id) => {
                        document.getElementById(`new-file-${id}`)
                            .remove(); /* Logic thực tế cần filter mảng pendingFiles */
                    };

                    // 3. Xử lý xóa Media cũ (Client-side UI)
                    window.remove
