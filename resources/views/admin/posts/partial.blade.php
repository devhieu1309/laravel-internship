@php
    $isAdmin = auth()->user()?->role === 'admin';
@endphp
<div id="content-posts" class="module-content">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <!-- Tiêu đề -->
        <h2 class="mb-2 mb-md-0">Quản lý bài viết</h2>

        <!-- Form tìm kiếm + nút Thêm -->
        <div class="d-flex flex-wrap align-items-center">
            <a href="{{ $isAdmin ? route('admin.posts.create') : '#' }}"
               class="btn btn-primary mb-2 mb-md-0 {{ $isAdmin ? '' : 'disabled' }}"
               @unless($isAdmin)
                   aria-disabled="true"
                   tabindex="-1"
                   title="Chỉ quản trị viên mới có thể thêm bài viết"
               @endunless>
                <i class="bi bi-plus-lg"></i> Thêm bài viết
            </a>
        </div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-12 col-md-6 col-xl-4 ms-auto">
            <form action="{{ route('admin.posts.index') }}" method="GET"
                class="d-flex flex-column flex-md-row gap-2" id="searchForm">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Nhập tiêu đề bài viết"
                        value="{{ request('keyword') }}" aria-label="Tìm kiếm">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <select name="category_id" class="form-select">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->display_name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        @if($posts->count() > 0)
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px">STT</th>
                                <th style="width: 80px">Ảnh</th>
                                <th>Tiêu đề</th>
                                <th style="width: 160px">Danh mục</th>
                                <th style="width: 160px">Đường dẫn</th>
                                <th style="width: 120px">Tác giả</th>
                                <th style="width: 140px">Ngày đăng</th>
                                @if ($isAdmin)
                                    <th style="width: 140px">Hành động</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($posts as $index => $post)
                                <tr>
                                    <td>{{ ($posts->currentPage() - 1) * $posts->perPage() + $index + 1 }}</td>
                                    <td>
                                        <div class="ratio ratio-1x1" style="width: 56px;">
                                            @if ($post->thumbnail)
                                                <img src="{{ Storage::url($post->thumbnail) }}" class="rounded object-fit-cover" alt="{{ $post->title }}">
                                            @else
                                                <div class="bg-light border rounded d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $post->title }}</div>
                                        <small class="text-muted">{{ Str::limit($post->excerpt ?? $post->content, 70) }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $post->category->name ?? 'Không có' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $post->slug }}</span>
                                    </td>
                                    <td>{{ $post->author }}</td>
                                    <td>{{ $post->created_at->format('d/m/Y H:i') }}</td>
                                    @if ($isAdmin)
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('admin.posts.edit', $post) }}"
                                                    class="btn btn-sm btn-outline-primary me-1">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger me-1"
                                                        onclick="return confirm('Bạn chắc chắn muốn xóa?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end align-items-center">
                <div class="mt-3">
                    {{ $posts->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            <div class="card-body text-center py-5">
                <i class="bi bi-journal-text fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-4">Chưa có bài viết nào</p>
                @if ($isAdmin)
                    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Thêm bài viết đầu tiên
                    </a>
                @else
                    <button class="btn btn-primary disabled" type="button" aria-disabled="true">
                        <i class="bi bi-lock"></i> Chỉ admin mới có thể thêm
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>

