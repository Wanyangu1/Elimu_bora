<header id="header" class="d-flex align-items-center justify-content-between px-4">
    <div class="d-flex align-items-center">
        <button id="sidebar-toggler" class="me-3">
            <i class="bi bi-list"></i>
        </button>
        <h4 class="mb-0">Welcome back, {{ $user->name ?? 'Student' }}!</h4>
    </div>

    <div class="user-menu d-flex align-items-center">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
                <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name ?? 'Student') . '&background=random' }}" alt="User Avatar" class="me-2">
                <span class="d-none d-md-inline">{{ $user->name ?? 'Student' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</header>
