<nav class="navbar navbar-expand-lg navbar-light navbar-custom px-4">
    <div class="container-fluid">
        <h5 class="mb-0 fw-bold text-primary">{{ Auth::user()->name ?? 'Guest' }}</h5>
        <div class="d-flex align-items-center">
            <span class="me-3 text-muted">{{ Auth::user()->role ?? 'User' }}</span>
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" class="rounded-circle" width="40">
        </div>
    </div>
</nav>
