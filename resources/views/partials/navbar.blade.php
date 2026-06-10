<nav class="topbar sticky-top px-3 py-2 d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-2">
        <button id="sidebarToggle" class="btn btn-outline-secondary d-lg-none" type="button">
            <i class="bi bi-list"></i>
        </button>
        <h1 class="h5 mb-0">@yield('page_title', 'Dashboard')</h1>
    </div>

    <div class="d-flex align-items-center gap-2">
        <span class="text-secondary small">{{ now()->format('d M Y') }}</span>
        <div class="dropdown">
            <button class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown" type="button">
                <i class="bi bi-person-circle me-1"></i>
                {{ auth()->user()->name ?? 'Guest User' }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text text-secondary small">Role: {{ auth()->user()->role ?? '-' }}</span></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
