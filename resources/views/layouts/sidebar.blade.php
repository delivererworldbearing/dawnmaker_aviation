<aside class="app-sidebar dm-sidebar shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link text-decoration-none">
            <i class="bi bi-airplane-engines-fill dm-brand-accent me-2"></i>
            <span class="dm-brand-text">DAWN<span class="dm-brand-accent">MAKER</span></span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @if (auth()->user()->role === 'admin')
                    <li class="nav-item {{ request()->routeIs('pilot.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('pilot.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people-fill"></i>
                            <p>
                                Data Master
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('pilot.index') }}"
                                   class="nav-link {{ request()->routeIs('pilot.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-airplane"></i>
                                    <p>Data Pilot</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('profil.edit') }}"
                           class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-badge"></i>
                            <p>Profil Pilot Saya</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
