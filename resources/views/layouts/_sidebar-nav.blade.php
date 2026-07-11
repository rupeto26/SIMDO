<ul class="nav flex-column p-2">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>

    @if (auth()->user()?->isAdministrator())
        <li class="nav-item mt-2">
            <small class="text-uppercase text-secondary px-2">Master Data</small>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('master-pegawai.*') ? 'active' : '' }}" href="{{ route('master-pegawai.index') }}">
                <i class="bi bi-people"></i> Pegawai
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('master-kanwil.*') ? 'active' : '' }}" href="{{ route('master-kanwil.index') }}">
                <i class="bi bi-building"></i> Kanwil
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('master-kantah.*') ? 'active' : '' }}" href="{{ route('master-kantah.index') }}">
                <i class="bi bi-building"></i> Kantah
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('master-wilayah.*') ? 'active' : '' }}" href="{{ route('master-wilayah.index') }}">
                <i class="bi bi-geo-alt"></i> Wilayah
            </a>
        </li>

        <li class="nav-item mt-2">
            <small class="text-uppercase text-secondary px-2">Template Studio</small>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('templates.*') ? 'active' : '' }}" href="{{ route('templates.index') }}">
                <i class="bi bi-file-earmark-text"></i> Dynamis Template
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('templates-v2.*') ? 'active' : '' }}" href="{{ route('templates-v2.index') }}">
                <i class="bi bi-file-earmark-lock"></i> Static Template
            </a>
        </li>
    @endif

    <li class="nav-item mt-2">
        <small class="text-uppercase text-secondary px-2">Dokumen</small>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('generate.*') ? 'active' : '' }}" href="{{ route('generate.index') }}">
            <i class="bi bi-magic"></i> Generate Dokumen
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('history.*') ? 'active' : '' }}" href="{{ route('history.index') }}">
            <i class="bi bi-clock-history"></i> Riwayat
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('document-tools.*') ? 'active' : '' }}" href="{{ route('document-tools.index') }}">
            <i class="bi bi-file-earmark-arrow-up"></i> Konversi Dokumen
        </a>
    </li>
</ul>
