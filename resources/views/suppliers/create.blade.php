@extends('layout.master')
@section('title', 'Tambah Supplier')
@section('content')
<h1 class="h3 mb-4">Tambah Supplier</h1>
<div class="card card-lg"><div class="card-body">
  <form method="POST" action="{{ route('suppliers.store') }}">@csrf @include('suppliers._form')
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-light">Batal</a>
  </form>
</div></div>
@endsection
