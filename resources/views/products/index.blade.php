@extends('layouts.app')
@section('content')
<h1>Products</h1>

<form method="GET" action="{{ route('home') }}">
    <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search...">
    <button>Search</button>
</form>

<div class="grid">
    @foreach($products as $p)
    <div class="card">
        <a href="{{ route('product.show', $p->slug) }}">
            @if($p->image)
            <img src="{{ asset('storage/'.$p->image) }}" alt="">
            @endif
            <h3>{{ $p->title }}</h3>
            <p>{{ number_format($p->price,2) }} ৳</p>
        </a>
        <form method="POST" action="{{ route('cart.add') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $p->id }}">
            <input type="number" name="qty" value="1" min="1">
            <button>Add</button>
        </form>
    </div>
    @endforeach
</div>

{{ $products->links() }}
@endsection