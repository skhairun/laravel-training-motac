@extends('layouts.main')

@section('content')
<div class="container">
    <h1>Inventory Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $inventory->name }}</h5>
            <p class="card-text">Description: {{ $inventory->description }}</p>
            <p class="card-text">Quantity: {{ $inventory->quantity }}</p>
            <p class="card-text">Price: {{ $inventory->price }}</p>
            <a href="{{ route('inventories.edit', $inventory) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('inventories.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
