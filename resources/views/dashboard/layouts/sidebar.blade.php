<ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion " id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/dashboard" target="_self">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('img/logo-ma\'had-aly.png') }}" alt="" class="icon-mahad-aly">
        </div>
        <div class="sidebar-brand-text mx-2 sidebar-title-web">
            <h5 class="font-weight-bold">PMB</h5>
            <h6>{{ "Ma'had Aly" }}</h6>

        </div>
    </a>
    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="/dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        MASTER DATA
    </div>

    <!-- Nav Item - Utilities Collapse Menu -->
    <li class="nav-item {{ Request::is('dashboard/pendaftar*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="/dashboard/pendaftar">
            <i class="fas fa-fw fa-users"></i>
            <span>Pendaftar</span>
        </a>
    </li>
    <!-- Nav Item - Utilities Collapse Menu -->
    <li class="nav-item {{ Request::is('dashboard/mahasantri*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="/dashboard/mahasantri">
            <i class="fas fa-fw fa-user-graduate"></i>
            <span>Mahasantri</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>