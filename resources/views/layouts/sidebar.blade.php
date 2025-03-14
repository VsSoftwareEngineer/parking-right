<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Core</div>
                @if (Auth::user()->role == 'admin')
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fa-solid fa-users"></i></div>
                    Manage User
                </a>
                @else
                <a class="nav-link {{ request()->routeIs('auth.dashboard') ? 'active' : '' }}"
                    href="{{ route('auth.dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>
                <a class="nav-link collapsed {{ (request()->routeIs('auth.current_traffic_management') ? 'active' : request()->routeIs('auth.archived_traffic_management')) ? 'active' : '' }}"
                    href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false"
                    aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-wrench"></i></div>
                    Traffic Management
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ (request()->routeIs('auth.current_traffic_management') ? 'show' : request()->routeIs('auth.archived_traffic_management')) ? 'show' : '' }}"
                    id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link {{ request()->routeIs('auth.current_traffic_management') ? 'active' : '' }}"
                            href="{{ route('auth.current_traffic_management') }}">Current</a>
                        <a class="nav-link {{ request()->routeIs('auth.archived_traffic_management') ? 'active' : '' }}"
                            href="{{ route('auth.archived_traffic_management') }}">Archived</a>
                    </nav>
                </div>
                @if (Auth::user()->has_historical_event == 1)
                <a href="{{ route('auth.historical_event.event_list') }}"
                    class="nav-link {{ request()->routeIs('auth.historical_event.event_list') ? 'active' : '' }}">
                    <div class="sb-nav-link-icon"><i class="fa-regular fa-calendar-days"></i></div>
                    Historical Event
                </a>
                @endif
                <a href="{{ route('auth.traffic_info') }}"
                    class="nav-link {{ request()->routeIs('auth.traffic_info') ? 'active' : '' }}">
                    <div class="sb-nav-link-icon"><i class="fa-solid fa-traffic-light"></i></div>
                    Traffic Info
                </a>
                <a class="nav-link {{ request()->routeIs('auth.power_bi') ? 'active' : '' }}"
                    href="{{ route('auth.power_bi') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Power BI
                </a>
                @endif
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            {{ Auth::user()->name }}
        </div>
    </nav>
</div>
