@php
  $isActive = fn (string|array $patterns) => collect((array) $patterns)->contains(fn ($p) => request()->routeIs($p));
@endphp

<div id="miniSidebar">
  <div class="brand-logo">
    <a class="d-none d-md-flex align-items-center gap-2" href="{{ route('dashboard') }}">
      <img src="{{ asset('template/dist/assets/images/brand/logo/logo-icon.svg') }}" alt="" />
      <span class="fw-bold fs-4 site-logo-text">Management Stok</span>
    </a>
  </div>
  <ul class="navbar-nav flex-column">
    <li class="nav-item">
      <a class="nav-link {{ $isActive('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h6v8h-6z"/><path d="M4 16h6v4h-6z"/><path d="M14 12h6v8h-6z"/><path d="M14 4h6v4h-6z"/></svg>
        </span>
        <span class="text">Dashboard</span>
      </a>
    </li>

    <li class="nav-item"><div class="nav-heading">Master Data</div><hr class="mx-5 nav-line mb-1" /></li>
    <li class="nav-item">
      <a class="nav-link {{ $isActive('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3l8 4.5v9l-8 4.5l-8 -4.5v-9l8 -4.5"/></svg>
        </span>
        <span class="text">Barang</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ $isActive('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 21h18"/><path d="M5 21v-14l8 -4v18"/><path d="M19 21v-10l-6 -3"/></svg>
        </span>
        <span class="text">Supplier</span>
      </a>
    </li>

    <li class="nav-item"><div class="nav-heading">Transaksi</div><hr class="mx-5 nav-line mb-1" /></li>
    <li class="nav-item">
      <a class="nav-link {{ $isActive('stock-ins.*') ? 'active' : '' }}" href="{{ route('stock-ins.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
        </span>
        <span class="text">Barang Masuk</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ $isActive('stock-outs.*') ? 'active' : '' }}" href="{{ route('stock-outs.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14"/></svg>
        </span>
        <span class="text">Barang Keluar</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ $isActive('stock-adjustments.*') ? 'active' : '' }}" href="{{ route('stock-adjustments.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 7h16"/><path d="M10 11v6"/><path d="M14 7v10"/></svg>
        </span>
        <span class="text">Penyesuaian Stok</span>
      </a>
    </li>

    <li class="nav-item"><div class="nav-heading">Inventori</div><hr class="mx-5 nav-line mb-1" /></li>
    <li class="nav-item">
      <a class="nav-link {{ $isActive('inventory.current-stock') ? 'active' : '' }}" href="{{ route('inventory.current-stock') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/></svg>
        </span>
        <span class="text">Stok Saat Ini</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ $isActive('inventory.low-stock') ? 'active' : '' }}" href="{{ route('inventory.low-stock') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 9v4"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/></svg>
        </span>
        <span class="text">Stok Menipis</span>
      </a>
    </li>

    <li class="nav-item"><div class="nav-heading">Laporan</div><hr class="mx-5 nav-line mb-1" /></li>
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" href="{{ route('reports.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/></svg>
        </span>
        <span class="text">Export Laporan</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('reports.history', 'reports.download') ? 'active' : '' }}" href="{{ route('reports.history') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 11v6"/><path d="M9 14l3 3l3 -3"/></svg>
        </span>
        <span class="text">Laporan Saya</span>
      </a>
    </li>

    <li class="nav-item mt-4">
      <div class="text-center py-4 px-3">
        <div class="mb-2 small text-secondary">{{ auth()->user()->name }}</div>
        <div class="mb-3 badge bg-secondary-subtle text-secondary-emphasis">{{ auth()->user()->role->label() }}</div>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-outline-danger btn-sm w-100">Keluar</button>
        </form>
      </div>
    </li>
  </ul>
</div>
