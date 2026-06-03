@extends('layout.master')
@section('title', 'Penyesuaian Stok')
@section('content')
<h1 class="h3 mb-4">Penyesuaian Stok</h1>
<div class="card card-lg"><div class="card-body">
  <form method="POST" action="{{ route('stock-adjustments.store') }}">@csrf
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
      <div class="col-md-6 mb-3">
        <label class="form-label">Tipe <span class="text-danger">*</span></label>
        <select name="adjustment_type" class="form-select" required>
          @foreach ($adjustmentTypes as $type)
            <option value="{{ $type->value }}" @selected(old('adjustment_type') === $type->value)>{{ $type->label() }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Qty <span class="text-danger">*</span></label>
        <input type="number" name="qty" class="form-control" min="1" value="{{ old('qty', 1) }}" required />
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="remarks" class="form-control" rows="2">{{ old('remarks') }}</textarea>
    </div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('stock-adjustments.index') }}" class="btn btn-light">Batal</a>
  </form>
</div></div>
@endsection
