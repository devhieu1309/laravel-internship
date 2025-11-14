@php
    $isAdmin = auth()->user()?->role === 'admin';
@endphp
@php
    $isAdmin = auth()->user()?->role === 'admin';
@endphp
<div id="content-products" class="module-content">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <!-- Tiêu đề -->
        <h2 class="mb-2 mb-md-0">Quản lý sản phẩm</h2>

        <!-- Form tìm kiếm + nút Thêm -->
        <div class="d-flex flex-wrap align-items-center">
            <a href="{{ $isAdmin ? route('admin.products.create') : '#' }}"
               class="btn btn-primary mb-2 mb-md-0 {{ $isAdmin ? '' : 'disabled' }}"
               @unless($isAdmin)
                   aria-disabled="true"
                   tabindex="-1"
                   title="Chỉ quản trị viên mới có thể thêm sản phẩm"
               @endunless>
                <i class="bi bi-plus-lg"></i> Thêm sản phẩm
            </a>
        </div>
    </div>

    <div class="d-flex justify-content-end w-100 mb-3">
        <form action="{{ route('admin.products.index') }}" method="GET"
            class="input-group w-100 ms-auto" style="max-width: 320px;" id="searchForm">
            <input type="text" name="keyword" class="form-control" placeholder="Nhập tên sản phẩm"
                value="{{ request('keyword') }}" aria-label="Tìm kiếm">
            <button class="btn btn-outline-primary" type="submit" id="button-addon2">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <div class="card shadow-sm">
        @if($products->count() > 0)
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px">STT</th>
                                <th style="width: 260px">Hình ảnh</th>
                                <th style="width: 160px">Tên sản phẩm</th>
                                <th style="width: 120px">Giá</th>
                                @if ($isAdmin)
                                    <th style="width: 140px">Hành động</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($products as $index => $product)
                                <tr>
                                    <td>{{ ($products->currentPage() - 1) * $products->perPage() + $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('images/shopping.webp') }}" class="rounded me-3"
                                                style="width:64px;height:64px;object-fit:cover;">
                                        </div>
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td class="fw-semibold">{{ number_format($product->price) }}đ</td>
                                    @if ($isAdmin)
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('admin.products.edit', $product) }}"
                                                    class="btn btn-sm btn-outline-primary me-1">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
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
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            <div class="card-body text-center py-5">
                <i class="bi bi-box-seam fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-4">Chưa có sản phẩm nào</p>
                @if ($isAdmin)
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Thêm sản phẩm đầu tiên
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

