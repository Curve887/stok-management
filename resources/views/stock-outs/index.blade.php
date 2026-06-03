@extends('layout.master')
@section('title', 'Barang Keluar')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Barang Keluar</h1>
  <a href="{{ route('stock-outs.create') }}" class="btn btn-primary">Input Barang Keluar</a>
</div>
<div class="card card-lg">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr><th>Tanggal</th><th>Barang</th><th>Qty</th><th>Digunakan Untuk</th><th>User</th></tr>
      </thead>
      <tbody>
        @forelse ($stockOuts as $row)
          <tr>
            <td>{{ $row->used_date->format('d/m/Y') }}</td>
            <td>{{ $row->item?->part_code }} — {{ $row->item?->item_name }}</td>
            <td>{{ $row->qty }}</td>
            <td>{{ $row->used_for ?? '-' }}</td>
            <td>{{ $row->creator?->name }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada transaksi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($stockOuts->hasPages())<div class="card-footer">{{ $stockOuts->links() }}</div>@endif
</div>
@endsection
