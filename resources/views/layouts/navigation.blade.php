<nav class="navbar navbar-expand-lg navbar-dark border-bottom border-primary shadow-sm" style="background-color: #0d6efd;">
    <div class="container">
        
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
            <img src="{{ asset('img/kubar.png') }}" alt="Logo" width="35" height="40" class="d-inline-block align-text-top me-2 bg-white rounded p-1">
            <div class="d-flex flex-column" style="line-height: 1.2;">
                <span style="font-size: 1rem; letter-spacing: 0.5px;">SIA - DINAS PUPR</span>
                <span style="font-size: 0.7rem; opacity: 0.8; font-weight: normal;">Sistem Informasi Arsip</span>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav align-items-center">
                
                <li class="nav-item me-2">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold text-white' : 'text-white-50' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item me-3">
                    <a class="nav-link {{ request()->routeIs('surat.create') ? 'active fw-bold text-white' : 'text-white-50' }}" href="{{ route('surat.create') }}">
                        <i class="bi bi-plus-circle me-1"></i> Input Surat
                    </a>
                </li>

                <li class="nav-item d-none d-lg-block mx-2">
                    <span class="text-white-50">|</span>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white fw-semibold bg-white bg-opacity-10 rounded px-3 py-2" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-2"></i> {{ Auth::user()->name }}
                    </a>
                    
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="navbarDropdownMenuLink">
                        <li>
                            <div class="px-3 py-2 text-muted small border-bottom mb-2 bg-light">
                                Login sebagai: <br> <strong>{{ Auth::user()->email }}</strong>
                            </div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                <i class="bi bi-gear me-2 text-primary"></i> Edit Profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        
                        <li>
                            <a class="dropdown-item text-danger fw-bold py-2" href="{{ route('logout.manual') }}">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar Aplikasi
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>