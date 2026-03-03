@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Data Book</h3>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<form method="GET" action="{{ route('books.index') }}" class="row mb-3">

    <div class="col-md-4">
        <input type="text" name="search"
               value="{{ request('search') }}"
               class="form-control"
               placeholder="Cari Judul...">
    </div>

    <div class="col-md-4">
        <select name="category_id" class="form-select">
            <option value="">-- Semua Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <button class="btn btn-primary">Search</button>
    </div>

</form>

<p><strong>Total Book:</strong> {{ $books->count() }}</p>

<h5>Jumlah Book per Category:</h5>
<ul>
@foreach($bookPerCategory as $item)
    <li>
        {{ $item->nama_kategori }} :
        {{ $item->books_count }} Book
    </li>
@endforeach
</ul>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $key => $book)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $book->judul }}</td>
            <td>{{ $book->penulis }}</td>
            <td>{{ $book->tahun_terbit }}</td>
            <td>{{ $book->stok }}</td>
            <td>
                <a href="{{ route('books.edit',$book->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('books.destroy',$book->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection