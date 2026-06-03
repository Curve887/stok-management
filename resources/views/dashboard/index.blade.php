@extends('layout.master')

@section('title', 'Dashboard - Management Stok')

@section('content')
<div class="row mb-6 g-6">
  <div class="col-xl-8 col-lg-6">
    <div class="bg-gradient-mixed p-8 py-10 rounded-3 p-lg-7">
      <h1 class="fs-3">Halo, {{ auth()->user()->name }}</h1>
      <p class="mb-0">Dashboard Management Stok — pantau stok barang,</p>
      <p>pergerakan masuk/keluar, dan ringkasan inventori.</p>
      <a href="{{ route('inventory.low-stock') }}" class="btn btn-dark">Lihat Stok Menipis</a>
    </div>
  </div>
  <div class="col-xl-4 col-lg-6">
    <div class="card card-lg">
      <div class="card-body">
        <h5 class="mb-1">Info Cepat</h5>
        <p class="mb-0">Ada <strong>{{ $low_stock_count }}</strong> barang perlu perhatian reorder.</p>
        <div class="mt-4">
          <a href="{{ route('inventory.low-stock') }}" class="btn btn-white btn-sm">Detail</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row row-cols-1 row-cols-xl-4 row-cols-md-2 mb-6 g-6">
  <div class="col">
    <div class="card card-lg"><div class="card-body">
      <div class="text-secondary small">Total Barang</div>
      <div class="fs-3 fw-bold">{{ $total_items }}</div>
    </div></div>
  </div>
  <div class="col">
    <div class="card card-lg"><div class="card-body">
      <div class="text-secondary small">Stok Menipis</div>
      <div class="fs-3 fw-bold text-danger">{{ $low_stock_count }}</div>
    </div></div>
  </div>
  <div class="col">
    <div class="card card-lg"><div class="card-body">
      <div class="text-secondary small">Barang Masuk Hari Ini</div>
      <div class="fs-3 fw-bold">{{ $stock_in_today }}</div>
    </div></div>
  </div>
  <div class="col">
    <div class="card card-lg"><div class="card-body">
      <div class="text-secondary small">Barang Keluar Hari Ini</div>
      <div class="fs-3 fw-bold">{{ $stock_out_today }}</div>
    </div></div>
  </div>
</div>

<div class="row g-6">
  <div class="col-lg-6">
    <div class="card card-lg">
      <div class="card-header"><h5 class="mb-0">Stok Menipis</h5></div>
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Barang</th><th>Stok</th><th>Min</th></tr></thead>
          <tbody>
            @forelse ($low_stock_items as $item)
              <tr>
                <td>{{ $item->part_code }}</td>
                <td class="text-danger">{{ $item->current_stock }}</td>
                <td>{{ $item->minimum_stock }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center text-secondary">Semua stok aman.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card card-lg">
      <div class="card-header"><h5 class="mb-0">Aktivitas Terbaru</h5></div>
      <ul class="list-group list-group-flush">
        @forelse ($recent_activities as $log)
          <li class="list-group-item">
            <div class="small text-secondary">{{ $log->created_at?->diffForHumans() }} — {{ $log->user?->name ?? 'System' }}</div>
            <div>{{ $log->description ?? $log->activity }}</div>
          </li>
        @empty
          <li class="list-group-item text-secondary">Belum ada aktivitas.</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection
