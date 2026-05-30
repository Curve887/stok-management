@extends('layout.master')

@section('title', 'Dashboard - Management Stok')

@section('content')
<div class="row mb-6 g-6">
  <div class="col-xl-8 col-lg-6">
    <div class="bg-gradient-mixed p-8 py-10 rounded-3 p-lg-7">
      <h1 class="fs-3">Halo, selamat datang</h1>
      <p class="mb-0">Dashboard Management Stok — pantau stok barang,</p>
      <p>pergerakan masuk/keluar, dan ringkasan inventori.</p>
      <a href="#!" class="btn btn-dark">Lihat Stok</a>
    </div>
  </div>
  <div class="col-xl-4 col-lg-6">
    <div class="card card-lg">
      <div class="card-body">
        <div class="mb-4 position-relative py-2">
          <div>
            <h5 class="mb-1">Info Cepat</h5>
          </div>
        </div>
        <div>
          <h4>Periksa barang stok menipis</h4>
          <p class="mb-0">Pastikan reorder dilakukan sebelum stok habis.</p>
          <div class="mt-4">
            <a href="#!" class="btn btn-white btn-sm">Detail</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row row-cols-1 row-cols-xl-3 row-cols-md-3 mb-6 g-6">
  <div class="col">
    <div class="card card-lg">
      <div class="card-body d-flex flex-column gap-8">
        <div class="d-flex align-items-center gap-3">
          <div class="icon-shape icon-lg rounded-circle bg-warning-darker text-warning-lighter">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
              class="icon icon-tabler icons-tabler-outline icon-tabler-package">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M12 3l8 4.5v9l-8 4.5l-8 -4.5v-9l8 -4.5" />
              <path d="M12 12l8 -4.5" />
              <path d="M12 12v9" />
              <path d="M12 12l-8 -4.5" />
            </svg>
          </div>
          <div>Total Produk</div>
        </div>
        <div class="d-flex justify-content-between align-items-center lh-1">
          <div class="fs-3 fw-bold">128</div>
          <div class="text-success small"><span>+4</span></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card card-lg">
      <div class="card-body d-flex flex-column gap-8">
        <div class="d-flex align-items-center gap-3">
          <div class="icon-shape icon-lg rounded-circle bg-danger-darker text-danger-lighter">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
              class="icon icon-tabler icons-tabler-outline icon-tabler-alert-triangle">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M12 9v4" />
              <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
              <path d="M12 16h.01" />
            </svg>
          </div>
          <div>Stok Menipis</div>
        </div>
        <div class="d-flex justify-content-between align-items-center lh-1">
          <div class="fs-3 fw-bold">12</div>
          <div class="text-danger small"><span>Perlu restock</span></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card card-lg">
      <div class="card-body d-flex flex-column gap-8">
        <div class="d-flex align-items-center gap-3">
          <div class="icon-shape icon-lg rounded-circle bg-success-darker text-success-lighter">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
              class="icon icon-tabler icons-tabler-outline icon-tabler-arrows-exchange">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M7 16h10l-4 4" />
              <path d="M17 8h-10l4 -4" />
            </svg>
          </div>
          <div>Transaksi Hari Ini</div>
        </div>
        <div class="d-flex justify-content-between align-items-center lh-1">
          <div class="fs-3 fw-bold">24</div>
          <div class="text-success small"><span>Masuk/Keluar</span></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-6 mb-6">
  <div class="col-12">
    <div class="card card-lg">
      <div class="card-header border-bottom-0">
        <h5 class="mb-0">Pergerakan Stok Terbaru</h5>
      </div>
      <div class="table-responsive">
        <table class="table text-nowrap mb-0 table-centered table-hover">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Produk</th>
              <th>Tipe</th>
              <th>Jumlah</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>TRX-001</td>
              <td>Kertas A4</td>
              <td>Masuk</td>
              <td>50</td>
              <td>{{ now()->format('d M Y') }}</td>
              <td><span class="badge text-success-emphasis bg-success-subtle">Selesai</span></td>
            </tr>
            <tr>
              <td>TRX-002</td>
              <td>Tinta Printer</td>
              <td>Keluar</td>
              <td>5</td>
              <td>{{ now()->subDay()->format('d M Y') }}</td>
              <td><span class="badge text-warning-emphasis bg-warning-subtle">Stok rendah</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
