<nav class="topbar d-flex align-items-center justify-content-between px-3 py-2">
    <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>
    <div class="fw-semibold d-none d-md-block text-secondary">@yield('title', 'Dashboard')</div>
    <div class="dropdown ms-auto">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <span class="d-none d-sm-inline">{{ auth()->user()?->name }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><span class="dropdown-item-text small text-muted">{{ auth()->user()?->email }}</span></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>
