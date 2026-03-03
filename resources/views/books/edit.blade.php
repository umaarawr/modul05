@extends('layouts.app')

@section('content')

<h3>Edit Book</h3>

<form action="{{ route('books.update',$book->id) }}" method="POST">
@csrf
@method('PUT')

<select name="category_id" class="form-control mb-2">
    @foreach($categories as $category)
        <option value="{{ $category->id }}"
            {{ $category->id == $book->category_id ? 'selected' : '' }}>
            {{ $category->nama_kategori }}
        </option>
    @endforeach
</select>

<input type="text" name="judul" value="{{ $book->judul }}" class="form-control mb-2">
<input type="text" name="penulis" value="{{ $book->penulis }}" class="form-control mb-2">
<input type="number" name="tahun_terbit" value="{{ $book->tahun_terbit }}" class="form-control mb-2">
<input type="number" name="stok" value="{{ $book->stok }}" class="form-control mb-2">

<button class="btn btn-primary">Update</button>
<a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>

</form>

@endsection