@extends('layouts.app')

@section('content')

<h3>Tambah Book</h3>

<form action="{{ route('books.store') }}" method="POST">
@csrf

<select name="category_id" class="form-control mb-2">
    <option value="">-- Pilih Kategori --</option>
    @foreach($categories as $category)
        <option value="{{ $category->id }}">
            {{ $category->nama_kategori }}
        </option>
    @endforeach
</select>

<input type="text" name="judul" class="form-control mb-2" placeholder="Judul">
<input type="text" name="penulis" class="form-control mb-2" placeholder="Penulis">
<input type="number" name="tahun_terbit" class="form-control mb-2" placeholder="Tahun">
<input type="number" name="stok" class="form-control mb-2" placeholder="Stok">

<button class="btn btn-success">Simpan</button>
<a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>

</form>

@endsection