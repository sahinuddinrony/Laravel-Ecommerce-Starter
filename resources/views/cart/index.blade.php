@extends('layouts.app')
@section('content')
<h1>Your Cart</h1>

<form method="POST" action="{{ route('cart.update') }}">
    @csrf
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $total=0; @endphp
            @foreach($items as $id => $entry)
            @php
            $product = $entry['product'];
            $qty = $entry['quantity'];
            $sub = $product->price * $qty;
            $total += $sub;
            @endphp
            <tr>
                <td>{{ $product->title }}</td>
                <td><input type="number" name="items[{{ $id }}]" value="{{ $qty }}" min="1"></td>
                <td>{{ number_format($product->price,2) }}</td>
                <td>{{ number_format($sub,2) }}</td>
                <td>
                    <form method="POST" action="{{ route('cart.remove') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $id }}">
                        <button>Remove</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div>Total: {{ number_format($total,2) }}</div>
    <button>Update cart</button>
</form>

@if($total > 0)
<a href="{{ route('checkout.index') }}">Proceed to Checkout</a>
@endif
@endsection