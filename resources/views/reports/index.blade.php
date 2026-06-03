@extends('layout.master')
@section('title', 'Export Laporan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h1 class="h3 mb-0">Export Laporan</h1>
  <a href="{{ route('reports.history') }}" class="btn btn-outline-secondary">Laporan Saya</a>
</div>
<div class="row g-4">
  @foreach ([
    ['type' => 'items', 'label' => 'Laporan Barang'],
    ['type' => 'low_stock', 'label' => 'Stok Menipis'],
    ['type' => 'transactions', 'label' => 'Riwayat Transaksi'],
  ] as $report)
    <div class="col-md-4">
      <div class="card card-lg h-100">
        <div class="card-body d-flex flex-column">
          <h5>{{ $report['label'] }}</h5>
          <p class="text-secondary small flex-grow-1">Export langsung atau antrekan untuk dataset besar (queue).</p>
          <form method="POST" action="{{ route('reports.export') }}" class="d-flex flex-column gap-2">
            @csrf
            <input type="hidden" name="type" value="{{ $report['type'] }}" />
            <div class="row g-2">
              <div class="col-6">
                <select name="format" class="form-select form-select-sm" required>
                  <option value="excel">Excel</option>
                  <option value="pdf">PDF</option>
                </select>
              </div>
              <div class="col-6">
                <div class="form-check mt-1">
                  <input class="form-check-input" type="checkbox" name="async" value="1" id="async-{{ $report['type'] }}" />
                  <label class="form-check-label small" for="async-{{ $report['type'] }}">Via Queue</label>
                </div>
              </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Export</button>
          </form>
        </div>
      </div>
    </div>
  @endforeach
</div>
<p class="mt-4 small text-secondary">
  Export via queue akan muncul di <a href="{{ route('reports.history') }}">Laporan Saya</a> setelah selesai.
  Jalankan <code>php artisan queue:work</code> agar proses berjalan.
</p>
@endsection
