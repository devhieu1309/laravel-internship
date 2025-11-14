<div id="content-post-categories" class="module-content">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="mb-2 mb-md-0">Danh mục bài viết</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.post-categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Thêm danh mục
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Quản lý bài viết</h5>
                    <ul class="mb-0 smaller">
                        <li>Tên bài viết</li>
                        <li>Chọn danh mục</li>
                        <li>Ảnh đại diện</li>
                        <li>Miêu tả chi tiết</li>
                        <li>Đường dẫn (slug)</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Danh mục bài viết</h5>
                    <ul class="mb-0 smaller">
                        <li>Tên danh mục</li>
                        <li>Ảnh đại diện</li>
                        <li>Chọn danh mục cha (tối đa 3 cấp)</li>
                        <li>Miêu tả chi tiết</li>
                        <li>Đường dẫn</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Tìm kiếm danh mục</h5>
                    <form action="{{ route('admin.post-categories.index') }}" method="GET" class="input-group" id="searchForm">
                        <input type="text" name="keyword" class="form-control" placeholder="Nhập tên danh mục" value="{{ request('keyword') }}">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                    <p class="text-muted small mt-2 mb-0">Có thể tìm theo tên hoặc slug.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px">STT</th>
                            <th style="width: 90px">Ảnh</th>
                            <th>Tên danh mục</th>
                            <th style="width: 160px">Danh mục cha</th>
                            <th style="width: 180px">Đường dẫn</th>
                            <th style="width: 120px" class="text-center">Cấp</th>
                            <th style="width: 150px">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}</td>
                                <td>
                                    <div class="ratio ratio-1x1" style="width: 56px;">
                                        @if ($category->thumbnail)
                                            <img src="{{ Storage::url($category->thumbnail) }}" class="rounded object-fit-cover" alt="{{ $category->name }}">
                                        @else
                                            <div class="bg-light border rounded d-flex align-items-center justify-content-center">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                    <p class="text-muted small mb-0">{{ Str::limit($category->description, 60) }}</p>
                                </td>
                                <td>{{ $category->parent?->name ?? 'Không có' }}</td>
                                <td><span class="text-muted">{{ $category->slug }}</span></td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $category->depth }}</span>
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('admin.post-categories.edit', $category) }}" class="btn btn-sm btn-outline-primary me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.post-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa danh mục này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-folder2-open fs-2 mb-2 d-block"></i>
                                    Chưa có danh mục nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

