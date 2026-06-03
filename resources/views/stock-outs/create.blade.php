@extends('layout.master')
@section('title', 'Input Barang Keluar')
@section('content')
<h1 class="h3 mb-4">Input Barang Keluar</h1>
<div class="card card-lg"><div class="card-body">
  <form method="POST" action="{{ route('stock-outs.store') }}">@csrf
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
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">Qty <span class="text-danger">*</span></label>
        <input type="number" name="qty" class="form-control" min="1" value="{{ old('qty', 1) }}" required />
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="used_date" class="form-control" value="{{ old('used_date', now()->toDateString()) }}" required />
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Digunakan Untuk / Project</label>
        <input type="text" name="used_for" class="form-control" value="{{ old('used_for') }}" />
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="remarks" class="form-control" rows="2">{{ old('remarks') }}</textarea>
    </div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('stock-outs.index') }}" class="btn btn-light">Batal</a>
  </form>
</div></div>
@endsection
