<!-- ==========================================
     START: Sidebar Component
     Highly polished, dark-green sticky navigation
========================================== -->
<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-asterisk"></i>
        <span>Admin Binggo Card</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
        <!-- Group: Menu -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu</div>

            <ul class="sidebar-menu-list">
                <!-- Dashboard -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       id="menu-overview"
                       title="Overview">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Data Photocard -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.card.index') }}"
                    class="sidebar-menu-link {{ request()->routeIs('admin.card.*') ? 'active' : '' }}"
                    id="menu-buku" title="Data Card">
                        <i class="bi bi-book"></i>
                        <span>Data Card</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.grup.index') }}"
                    class="sidebar-menu-link {{ request()->routeIs('admin.grup.*') ? 'active' : '' }}"
                    id="menu-grup" title="Data Grup">
                    <i class="bi bi-tags"></i>
                    <span>Data Grup</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.supplier.index')}}"
                    class="sidebar-menu-link {{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}"
                    id="menu-supplier" title="Data Supplier">
                    <i class="bi bi-tags"></i>
                    <span>Data Supplier</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.order.index') }}"
                    class="sidebar-menu-link {{ request()->routeIs('admin.order.*') ? 'active' : '' }}"
                    id="menu-grup" title="Order">
                    <i class="bi bi-tags"></i>
                    <span>Order</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
    <div class="sidebar-profile">
        <img src="{{ asset('assetsAdmin/images/avatar.png') }}"
             alt="Administrator"
             class="sidebar-profile-img"
             onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
        <div class="sidebar-profile-info">
        <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
        <div class="sidebar-profile-email">{{ Auth::user()->email }}</div>
        </div>
    </div>
</div>
<!-- ==========================================
     END: Sidebar Component
========================================== -->