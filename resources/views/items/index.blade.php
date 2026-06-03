@extends('layout.master')

@section('title', 'Master Barang - Management Stok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Master Barang</h1>
  <a href="{{ route('items.create') }}" class="btn btn-primary">Tambah Barang</a>
</div>

<form method="GET" class="row g-3 mb-4">
  <div class="col-md-6">
    <input type="search" name="search" class="form-control" placeholder="Cari kode atau nama..." value="{{ request('search') }}" />
  </div>
  <div class="col-md-2">
    <button class="btn btn-secondary w-100" type="submit">Cari</button>
  </div>
</form>

<div class="card card-lg">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>Kode Part</th>
          <th>Nama</th>
          <th>UOM</th>
          <th>Stok</th>
          <th>Min. Stok</th>
          <th>Lokasi</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($items as $item)
          <tr>
            <td>{{ $item->part_code }}</td>
            <td>{{ $item->item_name }}</td>
            <td>{{ $item->uom }}</td>
            <td>
              <span class="badge {{ $item->isLowStock() ? 'bg-danger' : 'bg-success' }}">
                {{ $item->current_stock }}
              </span>
            </td>
            <td>{{ $item->minimum_stock }}</td>
            <td>{{ $item->location ?? '-' }}</td>
            <td class="text-end">
              <a href="{{ route('inventory.stock-card', $item) }}" class="btn btn-sm btn-outline-secondary">Kartu Stok</a>
              <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
              <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada data barang.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($items->hasPages())
    <div class="card-footer">{{ $items->links() }}</div>
  @endif
</div>
@endsection
