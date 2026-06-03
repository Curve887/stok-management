@extends('layout.master')

@section('title', 'Tambah Barang - Management Stok')

@section('content')
<h1 class="h3 mb-4">Tambah Barang</h1>
<div class="card card-lg">
  <div class="card-body">
    <form method="POST" action="{{ route('items.store') }}">
      @csrf
      @include('items._form')
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('items.index') }}" class="btn btn-light">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
