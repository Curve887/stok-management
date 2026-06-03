@extends('layout.master')
@section('title', 'Stok Menipis')
@section('content')
<h1 class="h3 mb-4">Peringatan Stok Menipis</h1>
<div class="alert alert-warning">Barang dengan stok saat ini ≤ stok minimum perlu segera di-reorder.</div>
<div class="card card-lg">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th>Kode</th><th>Nama</th><th>Stok</th><th>Min</th><th>Selisih</th><th></th></tr></thead>
      <tbody>
        @forelse ($items as $item)
          <tr>
            <td>{{ $item->part_code }}</td>
            <td>{{ $item->item_name }}</td>
            <td class="text-danger fw-bold">{{ $item->current_stock }}</td>
            <td>{{ $item->minimum_stock }}</td>
            <td>{{ max(0, $item->minimum_stock - $item->current_stock) }}</td>
            <td><a href="{{ route('stock-ins.create') }}" class="btn btn-sm btn-primary">Input Masuk</a></td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-4 text-success">Semua stok dalam kondisi aman.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($items->hasPages())<div class="card-footer">{{ $items->links() }}</div>@endif
</div>
@endsection
