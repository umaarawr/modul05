@extends('layouts.app')

@section('content')

<h3>Tambah Category</h3>

<form action="{{ route('categories.store') }}" method="POST">
@csrf

<input type="text" name="nama_kategori"
       class="form-control mb-2"
       placeholder="Nama Kategori">

<button class="btn btn-success">Simpan</button>
<a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>

</form>

@endsection