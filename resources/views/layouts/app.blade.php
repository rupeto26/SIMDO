<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - SIMDO</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/interactions.css') }}">
    <style>
        .sidebar { min-height: 100vh; width: 240px; flex-shrink: 0; }
        .sidebar .nav-link, #mobile-sidebar .nav-link { color: rgba(255,255,255,.75); }
        .sidebar .nav-link.active, #mobile-sidebar .nav-link.active { color: #fff; background-color: rgba(255,255,255,.1); }
        .sidebar .nav-link:hover, #mobile-sidebar .nav-link:hover { color: #fff; }
        main { min-height: calc(100vh - 56px); min-width: 0; }
    </style>
    @stack('styles')
</head>
<body class="bg-body-tertiary">
    <nav class="navbar navbar-dark bg-dark px-3">
        <button class="btn btn-dark d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobile-sidebar">
            <i class="bi bi-list fs-4"></i>
        </button>
        <span class="navbar-brand mb-0 h1">
            <i class="bi bi-file-earmark-richtext"></i> SIMDO
        </span>
        <div class="dropdown">
            <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i> {{ auth()->user()?->name }}
                <span class="badge text-bg-secondary ms-1">{{ auth()->user()?->role?->label() }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-change-password">
                        <i class="bi bi-key"></i> Ubah Password
                    </button>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start bg-dark text-bg-dark d-md-none" tabindex="-1" id="mobile-sidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title"><i class="bi bi-file-earmark-richtext"></i> SIMDO</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            @include('layouts._sidebar-nav')
        </div>
    </div>

    <div class="d-flex">
        <div class="sidebar bg-dark d-none d-md-block">
            @include('layouts._sidebar-nav')
        </div>

        <main class="flex-fill p-4" id="main-content">
            @if (isset($breadcrumbs))
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @foreach ($breadcrumbs as $label => $url)
                            @if ($loop->last)
                                <li class="breadcrumb-item active">{{ $label }}</li>
                            @else
                                <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">@yield('page-title', 'Dashboard')</h1>
                <div>@yield('page-actions')</div>
            </div>

            @yield('content')
        </main>
    </div>

    <footer class="text-center text-muted small py-3">
        &copy; {{ now()->year }} SIMDO - Sistem Manajemen Dokumen
    </footer>

    <div id="page-loading-bar"></div>
    <div id="page-loading-overlay">
        <div class="doc-loader">
            <span class="doc"></span>
            <span class="doc"></span>
            <span class="doc"></span>
        </div>
        <div class="mt-3 text-muted small">Memuat...</div>
    </div>

    {{-- Shared confirmation modal: any <form> with data-confirm="..." gets
         intercepted (see interactions.js) and routed through this instead of
         the native browser confirm() dialog. --}}
    <div class="modal fade" id="modal-confirm-action" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i><span data-confirm-title>Konfirmasi Penghapusan</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" data-confirm-message></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" data-confirm-btn>Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-change-password" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('account.password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Ubah Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8" autocomplete="new-password">
                            <div class="form-text">Minimal 8 karakter.</div>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($errors->has('current_password') || $errors->has('password'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new bootstrap.Modal(document.getElementById('modal-change-password')).show();
            });
        </script>
    @endif

    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-stack"></div>
    @php
        $flashToasts = [];
        if (session('success')) $flashToasts[] = ['type' => 'success', 'text' => session('success')];
        if (session('error')) $flashToasts[] = ['type' => 'error', 'text' => session('error')];
        if ($errors->any() && !$errors->has('email') && !$errors->has('password') && !$errors->has('current_password')) {
            foreach ($errors->all() as $error) {
                $flashToasts[] = ['type' => 'error', 'text' => $error];
            }
        }
    @endphp
    <script type="application/json" id="flash-toasts">@json($flashToasts)</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/interactions.js') }}"></script>
    @stack('scripts')
</body>
</html>
