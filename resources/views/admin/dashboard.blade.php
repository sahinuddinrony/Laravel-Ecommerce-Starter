@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-500 text-white rounded-lg shadow p-6">
            <h2 class="text-lg">Total Products</h2>
            <p class="text-3xl font-semibold mt-2">{{ $totalProducts }}</p>
        </div>

        <div class="bg-green-500 text-white rounded-lg shadow p-6">
            <h2 class="text-lg">Total Categories</h2>
            <p class="text-3xl font-semibold mt-2">{{ $totalCategories }}</p>
        </div>

        <div class="bg-indigo-500 text-white rounded-lg shadow p-6">
            <h2 class="text-lg">Total Users</h2>
            <p class="text-3xl font-semibold mt-2">{{ $totalUsers }}</p>
        </div>
    </div>

    <div class="mt-10">
        <a href="{{ route('admin.products.index') }}"
            class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
            Manage Products
        </a>
    </div>
</div>
@endsection