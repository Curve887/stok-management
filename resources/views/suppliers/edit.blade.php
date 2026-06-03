@extends('layout.master')
@section('title', 'Edit Supplier')
@section('content')
<h1 class="h3 mb-4">Edit Supplier</h1>
<div class="card card-lg"><div class="card-body">
  <form method="POST" action="{{ route('suppliers.update', $supplier) }}">@csrf @method('PUT') @include('suppliers._form', ['supplier' => $supplier])
    <button class="btn btn-primary" type="submit">Perbarui</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-light">Batal</a>
  </form>
</div></div>
@endsection
