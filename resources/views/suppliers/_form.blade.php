<div class="mb-3">
  <label class="form-label">Nama Supplier <span class="text-danger">*</span></label>
  <input type="text" name="supplier_name" class="form-control" value="{{ old('supplier_name', optional($supplier ?? null)->supplier_name) }}" required />
</div>
<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Telepon</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', optional($supplier ?? null)->phone) }}" />
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', optional($supplier ?? null)->email) }}" />
  </div>
</div>
<div class="mb-3">
  <label class="form-label">Alamat</label>
  <textarea name="address" class="form-control" rows="2">{{ old('address', optional($supplier ?? null)->address) }}</textarea>
</div>
