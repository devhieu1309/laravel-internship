<!-- SIDEBAR (desktop) -->
<aside class="sidebar border-end bg-light vh-100 d-none d-lg-block p-3">
    <nav class="nav flex-column">
        @auth
            @if(auth()->user()->isAdmin())
                <a class="nav-link" href="#" data-target="dashboard" data-route="{{ route('dashboard.index') }}">
                    <i class="bi bi-speedometer2 me-2"></i>Trang chủ (Dashboard)
                </a>
                <a class="nav-link" href="#" data-target="users" data-route="{{ route('admin.users.index') }}">
                    <i class="bi bi-people me-2"></i>Quản lý người dùng
                </a>
            @endif
        @endauth
        <a class="nav-link" href="#" data-target="posts" data-route="{{ route('admin.posts.index') }}">
            <i class="bi bi-journal-text me-2"></i>Quản lý bài viết
        </a>
        <a class="nav-link" href="#" data-target="products" data-route="{{ route('admin.products.index') }}">
            <i class="bi bi-box-seam me-2"></i>Quản lý sản phẩm
        </a>
    </nav>
</aside>

<!-- SIDEBAR (mobile) -->
<aside class="sidebar border-end bg-light vh-100 p-3 d-lg-none" id="mobileSidebar" aria-hidden="true">
    <nav class="nav flex-column">
        @auth
            @if(auth()->user()->isAdmin())
                <a class="nav-link" href="#" data-target="dashboard" data-route="{{ route('dashboard.index') }}">
                    <i class="bi bi-speedometer2 me-2"></i>Trang chủ (Dashboard)
                </a>
                <a class="nav-link" href="#" data-target="users" data-route="{{ route('admin.users.index') }}">
                    <i class="bi bi-people me-2"></i>Quản lý người dùng
                </a>
            @endif
        @endauth
        <a class="nav-link" href="#" data-target="posts" data-route="{{ route('admin.posts.index') }}">
            <i class="bi bi-journal-text me-2"></i>Quản lý bài viết
        </a>
        <a class="nav-link" href="#" data-target="products" data-route="{{ route('admin.products.index') }}">
            <i class="bi bi-box-seam me-2"></i>Quản lý sản phẩm
        </a>
    </nav>
</aside>