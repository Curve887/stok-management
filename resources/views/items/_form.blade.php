<div class="mb-3">
  <label class="form-label">Kode Part <span class="text-danger">*</span></label>
  <input type="text" name="part_code" class="form-control" value="{{ old('part_code', optional($item ?? null)->part_code) }}" required />
</div>
<div class="mb-3">
  <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
  <input type="text" name="item_name" class="form-control" value="{{ old('item_name', optional($item ?? null)->item_name) }}" required />
</div>
<div class="mb-3">
  <label class="form-label">Deskripsi</label>
  <textarea name="description" class="form-control" rows="2">{{ old('description', optional($item ?? null)->description) }}</textarea>
</div>
<div class="row">
  <div class="col-md-4 mb-3">
    <label class="form-label">UOM <span class="text-danger">*</span></label>
    <input type="text" name="uom" class="form-control" value="{{ old('uom', optional($item ?? null)->uom ?? 'pcs') }}" required />
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label">Stok Minimum <span class="text-danger">*</span></label>
    <input type="number" name="minimum_stock" class="form-control" min="0" value="{{ old('minimum_stock', optional($item ?? null)->minimum_stock ?? 0) }}" required />
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="location" class="form-control" value="{{ old('location', optional($item ?? null)->location) }}" />
  </div>
</div>
<p class="small text-secondary">Stok saat ini hanya berubah melalui transaksi masuk, keluar, atau penyesuaian.</p>
