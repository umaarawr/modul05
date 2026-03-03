@extends('layouts.app')

@section('content')

<h3>Edit Category</h3>

<form action="{{ route('categories.update',$category->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama_kategori"
       value="{{ $category->nama_kategori }}"
       class="form-control mb-2">

<button class="btn btn-primary">Update</button>
<a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>

</form>

@endsection