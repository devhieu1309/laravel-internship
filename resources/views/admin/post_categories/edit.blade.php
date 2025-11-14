@extends('admin.layouts.master')

@section('title', 'Chỉnh sửa danh mục')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4 fw-bold">Chỉnh sửa danh mục</h2>

        <div class="card shadow-sm" style="max-width: 720px;">
            <div class="card-body">
                <form action="{{ route('admin.post-categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $category->name) }}" required maxlength="255">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold">Đường dẫn (slug) <span class="text-danger">*</span></label>
                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $category->slug) }}" required maxlength="255">
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="parent_id" class="form-label fw-semibold">Danh mục cha</label>
                        <select name="parent_id" id="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                            <option value="">-- Không chọn --</option>
                            @foreach ($options as $id => $label)
                                <option value="{{ $id }}" @selected(old('parent_id', $category->parent_id) == $id)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="thumbnail" class="form-label fw-semibold">Ảnh đại diện</label>
                        <input type="file" name="thumbnail" id="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/*">
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($category->thumbnail)
                            <div class="mt-2">
                                <span class="text-muted small d-block mb-1">Ảnh hiện tại:</span>
                                <img src="{{ Storage::url($category->thumbnail) }}" class="rounded" style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Miêu tả chi tiết</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.post-categories.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

