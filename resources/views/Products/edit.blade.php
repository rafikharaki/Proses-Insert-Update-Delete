@extends('layouts.app')
9
@section('content')
 <div class="container">
 <h1>Edit Produk</h1>
 <form method="POST" action="{{ route('products.update', $product->id)
}}">
 @csrf
 @method('PUT')
 <div class="mb-3">
 <label for="name" class="form-label">Nama Produk</label>
 <input type="text" class="form-control" name="name" value="{{
$product->name }}" required>
 </div>
 <div class="mb-3">
 <label for="price" class="form-label">Harga Produk</label>
 <input type="number" step="0.01" class="form-control"
name="price" value="{{ $product->price }}" required>
 </div>
 <div class="mb-3">
 <label for="description" class="form-label">Deskripsi</label>
 <textarea class="form-control" name="description">{{
$product->description }}</textarea>
 </div>
 <button type="submit" class="btn btn-primary">Update</button>
 </form>
 </div>
@endsection