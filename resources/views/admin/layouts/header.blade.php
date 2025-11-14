{{-- <nav class="navbar navbar-light bg-light px-4">
    <span class="navbar-brand">MyApp Admin</span>

    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
            {{ Auth::user()->name ?? 'Admin' }}
        </button>
        <ul class="dropdown-menu">
            <li class="dropdown-item">{{ Auth::user()->email ?? '' }}</li>
            <li><a class="dropdown-item" href="{{ route('logout') }}">Đăng xuất</a></li>
        </ul>
    </div>
</nav> --}}

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom fixed-top">
    <div class="container-fluid">
        <button class="btn d-lg-none" id="btn-toggle-sidebar" aria-label="Mở sidebar">
            <i class="bi bi-list fs-4"></i>
        </button>

        <a class="navbar-brand ms-2" href="#">MyApp Admin</a>

        <div class="d-flex align-items-center ms-auto">
            <div class="me-3 d-none d-md-block text-muted small">
                Xin chào, {{ optional(auth()->user())->name ?? 'Admin' }}
            </div>
            <button class="btn btn-outline-danger btn-sm" id="logoutBtn"><i class="bi bi-box-arrow-right"></i>
                Đăng xuất
            </button>
            <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </div>
</nav>