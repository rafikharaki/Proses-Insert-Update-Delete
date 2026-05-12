@extends('layouts.app')
@section('content')
 <div class="container">
 <h1>Daftar Produk</h1>
 <a href="{{ route('products.create') }}" class="btn btnprimary">Tambah Produk</a>
 <table class="table">
 <thead>
6
 <tr>
 <th>ID</th>
<th>Nama</th>
<th>Harga</th>
<th>Deskripsi</th>
<th>Aksi</th>
 </tr>
 </thead>
 <tbody>
 @foreach ($products as $product)
 <tr>
 <td>{{ $product->id }}</td>
<td>{{ $product->name }}</td>
<td>{{ $product->price }}</td>
<td>{{ $product->description }}</td>
<td>
 <a href="{{ route('products.edit', $product->id)
}}" class="btn btn-warning">Edit</a>
 <form action="{{ route('products.destroy',
$product->id) }}" method="POST" style="display:inline;">
 @csrf
@method('DELETE')
<button type="submit" class="btn btndanger">Hapus</button>
 </form>
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
@endsection