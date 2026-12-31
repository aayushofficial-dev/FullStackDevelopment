@extends('layout')
 
@section('title', 'Products')
 
@section('content')
<h2>Products</h2>
<form method="get">
    <input type="search" name="q" value="{{ $q }}">
    <button type="submit">Search</button>
</form>
<table>
    <tr><th>Image</th><th>Name</th><th>Price</th></tr>
    @forelse ($products as $product)
        <tr>
            <td>
                @if ($product['ProductImage'])
                    <img src="uploads/{{ $product['ProductImage'] }}"
                         alt="{{ $product['ProductName'] }}" width="80">
                @endif
            </td>
            <td>{{ $product['ProductName'] }}</td>
            <td>Rs {{ number_format($product['Price'], 2) }}</td>
        </tr>
    @empty
        <tr><td colspan="3">No products found.</td></tr>
    @endforelse
</table>

@endsection

