@extends('layout.master')

@section('title', 'Edit Barang - Management Stok')

@section('content')
<h1 class="h3 mb-4">Edit Barang</h1>
<div class="card card-lg">
  <div class="card-body">
    <form method="POST" action="{{ route('items.update', $item) }}">
      @csrf
      @method('PUT')
      @include('items._form', ['item' => $item])
      <p class="mb-3">Stok saat ini: <strong>{{ $item->current_stock }} {{ $item->uom }}</strong></p>
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('items.index') }}" class="btn btn-light">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
