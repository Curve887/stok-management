@extends('layout.master')
@section('title', 'Penyesuaian Stok')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Penyesuaian Stok</h1>
  <a href="{{ route('stock-adjustments.create') }}" class="btn btn-primary">Input Penyesuaian</a>
</div>
<div class="card card-lg">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr><th>Tanggal</th><th>Barang</th><th>Tipe</th><th>Qty</th><th>User</th></tr>
      </thead>
      <tbody>
        @forelse ($adjustments as $row)
          <tr>
            <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $row->item?->part_code }} — {{ $row->item?->item_name }}</td>
            <td>{{ $row->adjustment_type->label() }}</td>
            <td>{{ $row->qty }}</td>
            <td>{{ $row->creator?->name }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada penyesuaian.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($adjustments->hasPages())<div class="card-footer">{{ $adjustments->links() }}</div>@endif
</div>
@endsection
