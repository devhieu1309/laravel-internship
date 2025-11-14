@php
    $currentUser = auth()->user();
@endphp
<div id="content-users" class="module-content">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="mb-2 mb-md-0">Quản lý người dùng</h2>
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
        <div class="col-12 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Permission (Quyền hạn)</h5>
                    <p class="text-muted small mb-2">
                        Quy định những hành động mà mỗi vai trò có thể thực hiện.
                    </p>
                    <ul class="small mb-0">
                        <li><strong>Admin:</strong> truy cập mọi trang, thêm/sửa/xóa sản phẩm & bài viết, quản lý người dùng.</li>
                        <li><strong>User:</strong> chỉ xem danh sách sản phẩm/bài viết.</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Role (Vai trò)</h5>
                    <p class="text-muted small mb-2">
                        Vai trò xác định nhóm quyền cho người dùng.
                    </p>
                    <ul class="small mb-0">
                        <li class="mb-1">
                            <span class="badge bg-danger">Admin</span> – sử dụng cho quản trị viên nội bộ.
                        </li>
                        <li>
                            <span class="badge bg-secondary">User</span> – dành cho nhân viên/khách hàng chỉ xem dữ liệu.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Lưu ý quản trị</h5>
                    <ul class="small mb-0">
                        <li>Luôn đảm bảo hệ thống có ít nhất 1 Admin.</li>
                        <li>Chỉ Admin mới được thay đổi vai trò.</li>
                        <li>Tất cả thao tác đều được lưu lại ở bảng Users.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap mb-3">
                <form action="{{ route('admin.users.index') }}" method="GET" class="input-group w-100 w-md-auto" style="max-width: 320px;" id="searchForm">
                    <input type="text" name="keyword" class="form-control" placeholder="Tìm theo tên hoặc email"
                        value="{{ request('keyword') }}" aria-label="Tìm kiếm">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Tên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Cập nhật</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $index => $user)
                            <tr>
                                <td>{{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">
                                        {{ strtoupper($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.users.updateRole', $user) }}" method="POST" class="d-flex gap-2 align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="form-select form-select-sm" style="max-width: 140px;" {{ $currentUser->is($user) ? 'disabled' : '' }}>
                                            @foreach ($roles as $value => $label)
                                                <option value="{{ $value }}" @selected($user->role === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary" {{ $currentUser->is($user) ? 'disabled' : '' }}>
                                            <i class="bi bi-save me-1"></i>Lưu
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    Chưa có người dùng nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

