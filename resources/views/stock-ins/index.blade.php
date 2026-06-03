@extends('layout.master')
@section('title', 'Barang Masuk')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Barang Masuk</h1>
  <a href="{{ route('stock-ins.create') }}" class="btn btn-primary">Input Barang Masuk</a>
</div>
<div class="card card-lg">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr><th>Tanggal</th><th>Barang</th><th>Supplier</th><th>Qty</th><th>Harga</th><th>User</th></tr>
      </thead>
      <tbody>
        @forelse ($stockIns as $row)
          <tr>
            <td>{{ $row->received_date->format('d/m/Y') }}</td>
            <td>{{ $row->item?->part_code }} — {{ $row->item?->item_name }}</td>
            <td>{{ $row->supplier?->supplier_name ?? '-' }}</td>
            <td>{{ $row->qty }}</td>
            <td>{{ number_format($row->price, 0, ',', '.') }}</td>
            <td>{{ $row->creator?->name }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada transaksi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($stockIns->hasPages())<div class="card-footer">{{ $stockIns->links() }}</div>@endif
</div>
@endsection
