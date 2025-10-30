<nav class="sidebar-nav d-flex flex-column flex-shrink-0 p-3 bg-white shadow-sm"
    style="width: 230px; min-height: 100vh; position: fixed; left: 0; top: 0; z-index: 1030;">
    <a href="#" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none">
        <span class="fs-4 fw-bold text-primary">Dashboard</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-2">
            <a href="#" class="nav-link active bg-gradient-primary text-white" aria-current="page">
                <i class="bi bi-house-door me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link dropdown-toggle text-primary" href="#" id="navbarDropdown" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-gear me-2"></i> Management
            </a>
            <ul class="dropdown-menu border-0 shadow" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="{{ route('employers.index') }}">Employer</a></li>
                {{-- <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#">Settings</a></li> --}}
            </ul>
        </li>
        {{-- <li class="nav-item mb-2">
            <a class="nav-link text-secondary" href="#">Profile</a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link text-secondary" href="#">Logout</a>
        </li> --}}
    </ul>
</nav>
