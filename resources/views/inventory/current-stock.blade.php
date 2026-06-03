@extends('layout.master')
@section('title', 'Stok Saat Ini')
@section('content')
<h1 class="h3 mb-4">Stok Saat Ini</h1>
<div class="card card-lg">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th>Kode</th><th>Nama</th><th>Stok</th><th>Min</th><th>Status</th><th></th></tr></thead>
      <tbody>
        @forelse ($items as $item)
          <tr>
            <td>{{ $item->part_code }}</td>
            <td>{{ $item->item_name }}</td>
            <td>{{ $item->current_stock }} {{ $item->uom }}</td>
            <td>{{ $item->minimum_stock }}</td>
            <td>
              @if ($item->isLowStock())
                <span class="badge bg-danger">Menipis</span>
              @else
                <span class="badge bg-success">Aman</span>
              @endif
            </td>
            <td><a href="{{ route('inventory.stock-card', $item) }}" class="btn btn-sm btn-outline-primary">Kartu Stok</a></td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-4">Tidak ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($items->hasPages())<div class="card-footer">{{ $items->links() }}</div>@endif
</div>
@endsection
