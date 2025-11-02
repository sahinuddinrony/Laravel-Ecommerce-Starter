@extends('layouts.app')
@section('content')
<h1>Checkout</h1>
<form method="POST" action="{{ route('checkout.place') }}">
    @csrf
    <label>Shipping Address</label>
    <textarea name="address" required></textarea>
    <h2>Order Summary</h2>
    <ul>
        @foreach($items as $it)
        <li>{{ $it['product']->title }} x {{ $it['quantity'] }} = {{ number_format($it['subtotal'],2) }}</li>
        @endforeach
    </ul>
    <div>Total: {{ number_format($total,2) }}</div>

    <button type="submit">Place Order (payment stub)</button>
</form>
@endsection