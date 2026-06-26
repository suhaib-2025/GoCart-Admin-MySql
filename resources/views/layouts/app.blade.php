<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>@yield('title', 'GoCart Admin')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon_io/apple-touch-icon.png') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon_io/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon_io/favicon-16x16.png') }}">
  <link rel="manifest" href="{{ asset('assets/images/favicon_io/site.webmanifest') }}">

  <!-- Tabler Icons CSS CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.35.0/dist/tabler-icons.min.css">
  <!-- Core CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <style>
    .sidebar .nav-link[aria-expanded="true"] .collapse-icon {
      transform: rotate(180deg);
    }
    /* Fix Bootstrap collapse conflict with Tailwind CSS */
    .collapse:not(.show) {
      display: none !important;
    }
    .collapse.show {
      display: block !important;
      visibility: visible !important;
    }
  </style>
  @stack('styles')
</head>

<body>
  <div id="overlay" class="overlay"></div>
  <!-- TOPBAR -->
  <nav id="topbar" class="navbar bg-white border-bottom fixed-top topbar px-3">
    <button id="toggleBtn" class="d-none d-lg-inline-flex btn btn-light btn-icon btn-sm ">
      <i class="ti ti-layout-sidebar-left-expand"></i>
    </button>

    <!-- MOBILE -->
    <button id="mobileBtn" class="btn btn-light btn-icon btn-sm d-lg-none me-2">
      <i class="ti ti-layout-sidebar-left-expand"></i>
    </button>
    <div>
      <!-- Navbar nav -->
      <ul class="list-unstyled d-flex align-items-center mb-0 gap-1">
        <!-- User Dropdown -->
        <li class="dropdown">
          <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ asset(Auth::user()->avatar ?? 'assets/images/avatar/avatar-1.jpg') }}" alt="" class="avatar avatar-sm rounded-circle" style="object-fit: cover;" />
          </a>
          <div class="dropdown-menu dropdown-menu-end p-0" style="min-width: 200px;">
            <div>
              <div class="d-flex gap-3 align-items-center border-dashed border-bottom px-3 py-3">
                <img src="{{ asset(Auth::user()->avatar ?? 'assets/images/avatar/avatar-1.jpg') }}" alt="" class="avatar avatar-md rounded-circle" style="object-fit: cover;" />
                <div>
                  <h4 class="mb-0 small">{{ Auth::user()->name }}</h4>
                  <p class="mb-0 small">{{ Auth::user()->email }}</p>
                </div>
              </div>
              <div class="p-3 d-flex flex-column gap-1 small lh-lg">
                <a href="{{ route('dashboard') }}" class=""><span>Dashboard</span></a>
                <a href="{{ route('profile.edit') }}" class=""><span>My Profile</span></a>
                <a href="{{ route('inventory.index') }}" class=""><span>Inventory</span></a>
                <a href="{{ route('reports.index') }}" class=""><span>Reports</span></a>
                <hr class="my-1">
                <form action="{{ route('logout') }}" method="POST" id="logout-form-top">
                  @csrf
                  <button type="submit" class="dropdown-item p-0 text-danger bg-transparent border-0 small">
                    <i class="ti ti-logout me-1"></i> Log out
                  </button>
                </form>
              </div>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </nav>

  <!-- SIDEBAR -->
  <aside id="sidebar" class="sidebar">
    <div class="logo-area">
      <a href="{{ route('dashboard') }}" class="d-inline-flex align-items-center text-decoration-none">
        <img src="{{ asset('assets/images/logo-icon.svg') }}" alt="" width="24">
        <span class="logo-text ms-2 fw-bold text-dark fs-5">GoCart Admin</span>
      </a>
    </div>
    <ul class="nav flex-column">
      <li class="px-4 py-2"><small class="nav-text">Main</small></li>
      <li>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
          <i class="ti ti-home"></i><span class="nav-text">Dashboard</span>
        </a>
      </li>

      <!-- Inventory Collapsible Menu -->
      <li>
        <a class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('inventory.*') || request()->routeIs('products.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#inventoryMenu" role="button" aria-expanded="{{ request()->routeIs('inventory.*') || request()->routeIs('products.*') ? 'true' : 'false' }}" aria-controls="inventoryMenu">
          <span><i class="ti ti-box-seam"></i><span class="nav-text">Inventory</span></span>
          <i class="ti ti-chevron-down fs-6 collapse-icon" style="transition: transform 0.2s ease;"></i>
        </a>
        <div class="collapse {{ request()->routeIs('inventory.*') || request()->routeIs('products.*') ? 'show' : '' }}" id="inventoryMenu">
          <ul class="nav flex-column ms-4 border-start border-secondary-subtle ps-2 pb-2">
            <li>
              <a class="nav-link py-1 px-2 small {{ request()->routeIs('inventory.index') && !request('status') ? 'active fw-semibold' : '' }}" href="{{ route('inventory.index') }}">All Products</a>
            </li>
            <li>
              <a class="nav-link py-1 px-2 small {{ request('status') === 'active' ? 'active fw-semibold' : '' }}" href="{{ route('inventory.index', ['status' => 'active']) }}">Active Products</a>
            </li>
            <li>
              <a class="nav-link py-1 px-2 small {{ request('status') === 'inactive' ? 'active fw-semibold' : '' }}" href="{{ route('inventory.index', ['status' => 'inactive']) }}">Inactive Products</a>
            </li>
          </ul>
        </div>
      </li>

      <li>
        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
          <i class="ti ti-layout-grid"></i><span class="nav-text">Category Management</span>
        </a>
      </li>

      <li>
        <a class="nav-link {{ request()->routeIs('banners.*') ? 'active' : '' }}" href="{{ route('banners.index') }}">
          <i class="ti ti-photo"></i><span class="nav-text">Banner Management</span>
        </a>
      </li>

      <li>
        <a class="nav-link {{ request()->routeIs('coupons.*') ? 'active' : '' }}" href="{{ route('coupons.index') }}">
          <i class="ti ti-ticket"></i><span class="nav-text">Coupon Management</span>
        </a>
      </li>

      <li>
        <a class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}" href="{{ route('invoices.index') }}">
          <i class="ti ti-file-text"></i><span class="nav-text">Invoice Management</span>
        </a>
      </li>

      <!-- Order Management Collapsible Menu -->
      <li>
        <a class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('orders.*') || request()->routeIs('customers.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#ordersMenu" role="button" aria-expanded="{{ request()->routeIs('orders.*') || request()->routeIs('customers.*') ? 'true' : 'false' }}" aria-controls="ordersMenu">
          <span><i class="ti ti-shopping-cart"></i><span class="nav-text">Order Management</span></span>
          <i class="ti ti-chevron-down fs-6 collapse-icon" style="transition: transform 0.2s ease;"></i>
        </a>
        <div class="collapse {{ request()->routeIs('orders.*') || request()->routeIs('customers.*') ? 'show' : '' }}" id="ordersMenu">
          <ul class="nav flex-column ms-4 border-start border-secondary-subtle ps-2 pb-2">
            <li>
              <a class="nav-link py-1 px-2 small {{ request()->routeIs('orders.index') ? 'active fw-semibold' : '' }}" href="{{ route('orders.index') }}">Orders List</a>
            </li>
            <li>
              <a class="nav-link py-1 px-2 small {{ request()->routeIs('orders.create') ? 'active fw-semibold' : '' }}" href="{{ route('orders.create') }}">Place Order</a>
            </li>
          </ul>
        </div>
      </li>

      <li>
        <a class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" href="{{ route('reports.index') }}">
          <i class="ti ti-receipt"></i><span class="nav-text">Reports</span>
        </a>
      </li>
      <li>
        <a class="nav-link {{ request()->routeIs('docs.index') ? 'active' : '' }}" href="{{ route('docs.index') }}">
          <i class="ti ti-file-text"></i><span class="nav-text">Docs</span>
        </a>
      </li>

      <li class="px-4 pt-4 pb-2"><small class="nav-text">Account</small></li>
      <li>
        <form action="{{ route('logout') }}" method="POST" id="logout-form-sidebar" class="d-none">
          @csrf
        </form>
        <a class="nav-link text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
          <i class="ti ti-logout text-danger"></i><span class="nav-text text-danger">Log out</span>
        </a>
      </li>
    </ul>
  </aside>

  <!-- MAIN CONTENT -->
  <main id="content" class="content py-10">
    <div class="container-fluid">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @yield('content')
    </div>
  </main>

  <!-- Bootstrap JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Sidebar JS -->
  <script src="{{ asset('assets/js/sidebar.js') }}"></script>
  @stack('scripts')
</body>

</html>