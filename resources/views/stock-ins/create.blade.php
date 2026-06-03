@extends('layout.master')
@section('title', 'Input Barang Masuk')
@section('content')
<h1 class="h3 mb-4">Input Barang Masuk</h1>
<div class="card card-lg"><div class="card-body">
  <form method="POST" action="{{ route('stock-ins.store') }}">@csrf
    <div class="mb-3">
      <label class="form-label">Barang <span class="text-danger">*</span></label>
      <select name="item_id" class="form-select" required>
        <option value="">Pilih barang</option>
        @foreach ($items as $item)
          <option value="{{ $item->id }}" @selected(old('item_id') == $item->id)>
            {{ $item->part_code }} — {{ $item->item_name }} (stok: {{ $item->current_stock }})
          </option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Supplier</label>
      <select name="supplier_id" class="form-select">
        <option value="">— Opsional —</option>
        @foreach ($suppliers as $supplier)
          <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->supplier_name }}</option>
        @endforeach
      </select>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">Qty <span class="text-danger">*</span></label>
        <input type="number" name="qty" class="form-control" min="1" value="{{ old('qty', 1) }}" required />
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price" class="form-control" min="0" step="0.01" value="{{ old('price', 0) }}" />
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Tanggal Terima <span class="text-danger">*</span></label>
        <input type="date" name="received_date" class="form-control" value="{{ old('received_date', now()->toDateString()) }}" required />
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="remarks" class="form-control" rows="2">{{ old('remarks') }}</textarea>
    </div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('stock-ins.index') }}" class="btn btn-light">Batal</a>
  </form>
</div></div>
@endsection
