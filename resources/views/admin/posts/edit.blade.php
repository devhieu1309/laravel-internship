@extends('admin.layouts.master')

@section('title', 'Sửa bài viết')

@section('content')

    <div class="container mt-4">

        <h2 class="mb-4 fw-bold">Sửa bài viết</h2>

        <div class="card shadow-sm" style="max-width: 800px;">
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Vui lòng kiểm tra lại thông tin!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="postForm" action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="title" 
                               id="title"
                               class="form-control @error('title') is-invalid @enderror" 
                               placeholder="Nhập tiêu đề bài viết" 
                               value="{{ old('title', $post->title) }}"
                               minlength="3"
                               maxlength="255"
                               required>
                        <div class="invalid-feedback" id="title-error"></div>
                        @error('title')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold">Đường dẫn (slug) <span class="text-danger">*</span></label>
                        <input type="text"
                               name="slug"
                               id="slug"
                               class="form-control @error('slug') is-invalid @enderror"
                               placeholder="vd: toi-uu-bai-viet"
                               value="{{ old('slug', $post->slug) }}"
                               maxlength="255"
                               required>
                        <div class="invalid-feedback" id="slug-error"></div>
                        @error('slug')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="post_category_id" class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
                        <select name="post_category_id"
                                id="post_category_id"
                                class="form-select @error('post_category_id') is-invalid @enderror"
                                required>
                            <option value="">-- Chọn danh mục --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('post_category_id', $post->post_category_id) == $category->id)>
                                    {{ $category->display_name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="post_category_id-error"></div>
                        @error('post_category_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="thumbnail" class="form-label fw-semibold">Ảnh đại diện</label>
                        <input type="file"
                               name="thumbnail"
                               id="thumbnail"
                               class="form-control @error('thumbnail') is-invalid @enderror"
                               accept="image/*">
                        <div class="invalid-feedback" id="thumbnail-error"></div>
                        @error('thumbnail')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                        @if ($post->thumbnail)
                            <div class="mt-2">
                                <span class="text-muted small d-block mb-1">Ảnh hiện tại:</span>
                                <img src="{{ Storage::url($post->thumbnail) }}" class="rounded" style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label fw-semibold">Mô tả ngắn</label>
                        <textarea name="excerpt"
                                  id="excerpt"
                                  class="form-control @error('excerpt') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Tóm tắt nội dung">{{ old('excerpt', $post->excerpt) }}</textarea>
                        <div class="invalid-feedback" id="excerpt-error"></div>
                        @error('excerpt')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label fw-semibold">Tác giả <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="author" 
                               id="author"
                               class="form-control @error('author') is-invalid @enderror" 
                               placeholder="Nhập tên tác giả" 
                               value="{{ old('author', $post->author) }}"
                               minlength="2"
                               maxlength="100"
                               required>
                        <div class="invalid-feedback" id="author-error"></div>
                        @error('author')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label fw-semibold">Miêu tả chi tiết <span class="text-danger">*</span></label>
                        <textarea name="content" 
                                  id="content"
                                  class="form-control @error('content') is-invalid @enderror" 
                                  rows="10" 
                                  placeholder="Nhập nội dung bài viết"
                                  minlength="10"
                                  required>{{ old('content', $post->content) }}</textarea>
                        <div class="invalid-feedback" id="content-error"></div>
                        @error('content')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                            <i class="bi bi-check-lg"></i> Cập nhật bài viết
                        </button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary px-4">
                            <i class="bi bi-x-lg"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        // Client-side validation (same as create form)
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('postForm');
            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');
            const categorySelect = document.getElementById('post_category_id');
            const thumbnailInput = document.getElementById('thumbnail');
            const excerptInput = document.getElementById('excerpt');
            const authorInput = document.getElementById('author');
            const contentInput = document.getElementById('content');
            const submitBtn = document.getElementById('submitBtn');

            // Real-time validation
            function validateField(input, errorElement) {
                const value = input.value.trim();
                let isValid = true;
                let errorMessage = '';

                input.classList.remove('is-invalid', 'is-valid');

                if (input === titleInput) {
                    if (!value) {
                        errorMessage = 'Tiêu đề bài viết không được để trống.';
                        isValid = false;
                    } else if (value.length < 3) {
                        errorMessage = 'Tiêu đề bài viết phải có ít nhất 3 ký tự.';
                        isValid = false;
                    } else if (value.length > 255) {
                        errorMessage = 'Tiêu đề bài viết không được vượt quá 255 ký tự.';
                        isValid = false;
                    }
                } else if (input === slugInput) {
                    const regex = /^[a-z0-9-]+$/;
                    if (!value) {
                        errorMessage = 'Đường dẫn không được để trống.';
                        isValid = false;
                    } else if (!regex.test(value)) {
                        errorMessage = 'Đường dẫn chỉ gồm chữ thường, số và dấu gạch ngang.';
                        isValid = false;
                    } else if (value.length > 255) {
                        errorMessage = 'Đường dẫn không được vượt quá 255 ký tự.';
                        isValid = false;
                    }
                } else if (input === categorySelect) {
                    if (!value) {
                        errorMessage = 'Vui lòng chọn danh mục.';
                        isValid = false;
                    }
                } else if (input === thumbnailInput) {
                    if (input.files.length > 0) {
                        const file = input.files[0];
                        if (!file.type.startsWith('image/')) {
                            errorMessage = 'Ảnh đại diện phải là hình hợp lệ.';
                            isValid = false;
                        } else if (file.size > 2 * 1024 * 1024) {
                            errorMessage = 'Ảnh đại diện tối đa 2MB.';
                            isValid = false;
                        }
                    }
                } else if (input === excerptInput) {
                    if (value.length > 500) {
                        errorMessage = 'Mô tả ngắn tối đa 500 ký tự.';
                        isValid = false;
                    }
                } else if (input === authorInput) {
                    if (!value) {
                        errorMessage = 'Tên tác giả không được để trống.';
                        isValid = false;
                    } else if (value.length < 2) {
                        errorMessage = 'Tên tác giả phải có ít nhất 2 ký tự.';
                        isValid = false;
                    } else if (value.length > 100) {
                        errorMessage = 'Tên tác giả không được vượt quá 100 ký tự.';
                        isValid = false;
                    }
                } else if (input === contentInput) {
                    if (!value) {
                        errorMessage = 'Miêu tả chi tiết không được để trống.';
                        isValid = false;
                    } else if (value.length < 20) {
                        errorMessage = 'Miêu tả chi tiết phải có ít nhất 20 ký tự.';
                        isValid = false;
                    }
                }

                if (isValid) {
                    input.classList.add('is-valid');
                    errorElement.textContent = '';
                } else {
                    input.classList.add('is-invalid');
                    errorElement.textContent = errorMessage;
                }

                return isValid;
            }

            // Add event listeners
            [titleInput, slugInput, categorySelect, thumbnailInput, excerptInput, authorInput, contentInput].forEach(input => {
                if (input) {
                    const errorElement = document.getElementById(input.id + '-error');
                    
                    input.addEventListener('blur', function() {
                        validateField(input, errorElement);
                    });

                    input.addEventListener('input', function() {
                        if (this.classList.contains('is-invalid')) {
                            this.classList.remove('is-invalid');
                            if (errorElement) errorElement.textContent = '';
                        }
                    });
                }
            });

            // Form submission validation
            form.addEventListener('submit', function(e) {
                let isFormValid = true;
                const errorElements = {
                    title: document.getElementById('title-error'),
                    slug: document.getElementById('slug-error'),
                    category: document.getElementById('post_category_id-error'),
                    thumbnail: document.getElementById('thumbnail-error'),
                    excerpt: document.getElementById('excerpt-error'),
                    author: document.getElementById('author-error'),
                    content: document.getElementById('content-error')
                };

                if (!validateField(titleInput, errorElements.title)) isFormValid = false;
                if (!validateField(slugInput, errorElements.slug)) isFormValid = false;
                if (!validateField(categorySelect, errorElements.category)) isFormValid = false;
                if (!validateField(thumbnailInput, errorElements.thumbnail)) isFormValid = false;
                if (!validateField(excerptInput, errorElements.excerpt)) isFormValid = false;
                if (!validateField(authorInput, errorElements.author)) isFormValid = false;
                if (!validateField(contentInput, errorElements.content)) isFormValid = false;

                if (!isFormValid) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const firstInvalid = form.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                } else {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
                }
            });
        });
    </script>
    @endpush

@endsection

