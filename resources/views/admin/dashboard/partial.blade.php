<div id="content-dashboard" class="module-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Dashboard</h2>
    </div>
    
    {{-- Thống kê tổng quan --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-6">
            <div class="card p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Tổng số sản phẩm</div>
                        <div class="fs-4 fw-bold">{{ $totalProducts ?? 0 }}</div>
                    </div>
                    <i class="bi bi-box fs-1 text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-6">
            <div class="card p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Tổng số bài viết</div>
                        <div class="fs-4 fw-bold">{{ $totalPosts ?? 0 }}</div>
                    </div>
                    <i class="bi bi-file-text fs-1 text-info"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Biểu đồ thống kê theo tháng --}}
    <div class="card mt-4 shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-bar-chart me-2"></i>Thống kê số lượng bài viết / sản phẩm theo tháng
            </h5>
        </div>
        <div class="card-body">
            <canvas id="monthlyStatsChart" height="80"></canvas>
        </div>
    </div>

    {{-- Danh sách 5 sản phẩm mới nhất --}}
    <div class="card mt-4 shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">5 Sản phẩm mới nhất</h5>
        </div>
        <div class="card-body p-0">
            @if($products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px">STT</th>
                                <th style="width: 260px">Hình ảnh</th>
                                <th style="width: 160px">Tên sản phẩm</th>
                                <th style="width: 120px">Giá</th>
                                <th style="width: 200px">Mô tả</th>
                                <th style="width: 140px">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $index => $product)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('images/shopping.webp') }}" class="rounded me-3"
                                                style="width:64px;height:64px;object-fit:cover;">
                                        </div>
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td class="fw-semibold">{{ number_format($product->price) }}đ</td>
                                    <td>
                                        <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="{{ route('admin.products.edit', $product) }}"
                                                class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('admin.products.index') }}" 
                                                class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
                        Xem tất cả sản phẩm <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-box-seam fs-1 text-muted"></i>
                    <p class="text-muted mt-3">Chưa có sản phẩm nào</p>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Thêm sản phẩm đầu tiên
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Danh sách 5 bài viết mới nhất --}}
    <div class="card mt-4 shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">5 Bài viết mới nhất</h5>
        </div>
        <div class="card-body p-0">
            @if($posts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px">STT</th>
                                <th style="width: 200px">Tiêu đề</th>
                                <th style="width: 300px">Nội dung</th>
                                <th style="width: 150px">Tác giả</th>
                                <th style="width: 150px">Ngày tạo</th>
                                <th style="width: 140px">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($posts as $index => $post)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $post->title }}</strong>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ Str::limit($post->content, 80) }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $post->author }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $post->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="{{ route('admin.posts.edit', $post) }}"
                                                class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('admin.posts.index') }}" 
                                                class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-primary">
                        Xem tất cả bài viết <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-file-text fs-1 text-muted"></i>
                    <p class="text-muted mt-3">Chưa có bài viết nào</p>
                    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Thêm bài viết đầu tiên
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
(function() {
    // Khởi tạo biểu đồ ngay sau khi script được load
    function initChart() {
        const ctx = document.getElementById('monthlyStatsChart');
        if (ctx && typeof Chart !== 'undefined') {
            // Destroy existing chart if any
            if (ctx.chartInstance) {
                ctx.chartInstance.destroy();
            }
            
            const monthlyStats = @json($monthlyStats ?? ['months' => [], 'products' => [], 'posts' => []]);
            
            ctx.chartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: monthlyStats.months || [],
                    datasets: [
                        {
                            label: 'Sản phẩm',
                            data: monthlyStats.products || [],
                            borderColor: 'rgb(255, 193, 7)',
                            backgroundColor: 'rgba(255, 193, 7, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Bài viết',
                            data: monthlyStats.posts || [],
                            borderColor: 'rgb(13, 110, 253)',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }
    }
    
    // Khởi tạo ngay lập tức nếu DOM đã sẵn sàng
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initChart);
    } else {
        // DOM đã sẵn sàng, khởi tạo ngay
        initChart();
    }
})();
</script>
