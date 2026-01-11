<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="/dashboard" class="brand-link text-center">
        <span class="brand-text font-weight-light text-center">{{ env('APP_NAME') }}</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->name }}</a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                @foreach ($routes as $route)
                    @if (!$route['is_dropdown'])
                        {{-- MENU SINGLE --}}
                        <li class="nav-item">
                            <a href="{{ route($route['route_name']) }}" class="nav-link {{ request()->routeIs($route['route_active']) ? 'active' : '' }}">
                                <i class="nav-icon {{ $route['icon'] }}"></i>
                                <p>{{ $route['label'] }}</p>
                            </a>
                        </li>
                    @else
                        {{-- MENU DROPDOWN --}}
                        <li class="nav-item {{ request()->routeIs($route['route_active']) ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs($route['route_active']) ? 'active' : '' }}">
                                <i class="nav-icon {{ $route['icon'] }}"></i>
                                <p>
                                    {{ $route['label'] }}
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                {{-- Pastikan 'dropdown' di Aside.php adalah array di dalam array --}}
                                @foreach ($route['dropdown'] as $item)
                                    <li class="nav-item">
                                        <a href="{{ route($item['route_name']) }}" class="nav-link {{ request()->routeIs($item['route_active']) ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>{{ $item['label'] }}</p>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                @endforeach

            </ul>
        </nav>
    </div>
</aside>