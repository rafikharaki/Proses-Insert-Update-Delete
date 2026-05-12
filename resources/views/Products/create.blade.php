@extends('layouts.app')
@section('content')
 <div class="container">
 <h1>Tambah Produk</h1>
 <form method="POST" action="{{ route('products.store') }}">
 @csrf
 <div class="mb-3">
 <label for="name" class="form-label">Nama Produk</label>
 <input type="text" class="form-control" name="name" required>
 </div>
 <div class="mb-3">
 <label for="price" class="form-label">Harga Produk</label>
 <input type="number" step="0.01" class="form-control"
name="price" required>
 </div>
 <div class="mb-3">
 <label for="description" class="form-label">Deskripsi</label>
 <textarea class="form-control" name="description"></textarea>
 </div>
 <button type="submit" class="btn btn-primary">Tambah</button>
 </form>
 </div>
@endsection