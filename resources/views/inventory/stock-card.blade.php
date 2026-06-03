@extends('layout.master')
@section('title', 'Kartu Stok - ' . $item->part_code)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h3 mb-1">Kartu Stok</h1>
    <p class="text-secondary mb-0">{{ $item->part_code }} — {{ $item->item_name }} | Stok: <strong>{{ $item->current_stock }} {{ $item->uom }}</strong></p>
  </div>
  <a href="{{ route('items.index') }}" class="btn btn-light">Kembali</a>
</div>
<div class="card card-lg">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th>Tanggal</th><th>Tipe</th><th>Qty</th><th>Keterangan</th></tr></thead>
      <tbody>
        @forelse ($history as $row)
          <tr>
            <td>{{ \Illuminate\Support\Carbon::parse($row->transaction_date)->format('d/m/Y') }}</td>
            <td>
              @if ($row->type === 'in') <span class="badge bg-success">Masuk</span>
              @elseif ($row->type === 'out') <span class="badge bg-danger">Keluar</span>
              @else <span class="badge bg-warning">{{ $row->type }}</span>
              @endif
            </td>
            <td>{{ $row->qty }}</td>
            <td>{{ $row->remarks ?? '-' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center py-4">Belum ada riwayat transaksi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($history->hasPages())<div class="card-footer">{{ $history->links() }}</div>@endif
</div>
@endsection
