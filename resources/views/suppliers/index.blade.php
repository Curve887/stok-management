@extends('layout.master')

@section('title', 'Supplier - Management Stok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Supplier</h1>
  <a href="{{ route('suppliers.create') }}" class="btn btn-primary">Tambah Supplier</a>
</div>

<form method="GET" class="row g-3 mb-4">
  <div class="col-md-6">
    <input type="search" name="search" class="form-control" placeholder="Cari nama, email, telepon..." value="{{ request('search') }}" />
  </div>
  <div class="col-md-2"><button class="btn btn-secondary w-100" type="submit">Cari</button></div>
</form>

<div class="card card-lg">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Telepon</th>
          <th>Email</th>
          <th>Alamat</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($suppliers as $supplier)
          <tr>
            <td>{{ $supplier->supplier_name }}</td>
            <td>{{ $supplier->phone ?? '-' }}</td>
            <td>{{ $supplier->email ?? '-' }}</td>
            <td>{{ Str::limit($supplier->address, 40) ?: '-' }}</td>
            <td class="text-end">
              <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-primary">Edit</a>
              <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus supplier?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada supplier.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($suppliers->hasPages())<div class="card-footer">{{ $suppliers->links() }}</div>@endif
</div>
@endsection
