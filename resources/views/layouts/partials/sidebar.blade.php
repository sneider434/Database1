<style>
    .minimal-sidebar {
        background-color: #ffffff !important;
        border-right: 1px solid #e4e4e7 !important;
        box-shadow: none !important;
    }
    .minimal-sidebar .brand-link {
        border-bottom: 1px solid #f4f4f5 !important;
        padding: 1.15rem 1.25rem;
        color: #18181b !important;
    }
    .minimal-sidebar .nav-sidebar .nav-link {
        color: #52525b !important;
        border-radius: 10px;
        margin: 0.2rem 0.65rem;
        padding: 0.65rem 0.9rem;
        font-weight: 500;
        font-size: 0.92rem;
        transition: all 0.15s ease;
    }
    .minimal-sidebar .nav-sidebar .nav-link:hover {
        background-color: #f4f4f5 !important;
        color: #18181b !important;
    }
    .minimal-sidebar .nav-sidebar .nav-link.active {
        background-color: #18181b !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }
    .minimal-sidebar .nav-sidebar .nav-link.active i {
        color: #ffffff !important;
    }
    .minimal-sidebar .nav-icon {
        font-size: 0.9rem !important;
        margin-right: 0.6rem !important;
        color: #71717a;
    }
</style>

<aside class="main-sidebar minimal-sidebar">
    <a href="{{ route('home') }}" class="brand-link d-flex align-items-center text-decoration-none">
        <span class="d-inline-flex align-items-center justify-content-center mr-2"
              style="width: 28px; height: 28px; border-radius: 8px; background-color: #18181b; color: #ffffff; font-size: 0.8rem; font-weight: 700;">
            {{ strtoupper(substr(config('app.name'), 0, 1)) }}
        </span>
        <span class="brand-text" style="font-weight: 600; font-size: 1rem; letter-spacing: -0.02em; color: #18181b;">
            {{ config('app.name') }}
        </span>
    </a>

    <div class="sidebar px-0 pt-3">
        <div class="px-4 mb-2">
            <span class="text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.16em; font-weight: 600; color: #a1a1aa;">
                Menu
            </span>
        </div>

        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-th-large"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('events.index') }}"
                       class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Events</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('attendees.index') }}"
                       class="nav-link {{ request()->routeIs('attendees.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Attendees</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
