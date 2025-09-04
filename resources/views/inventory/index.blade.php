@extends('layouts.main')

@section('style')
<style>

</style>
@endsection

@section('content')
<div class="container">
    <h1>Inventory List</h1>
    <a href="{{ route('inventories.create') }}" class="btn btn-primary mb-3">Add Item</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventories as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->price }}</td>
                <td>
                    <a href="{{ route('inventories.show', $item) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('inventories.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('inventories.destroy', $item) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <h2>Audit Logs</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Inventory ID</th>
                <th>Action</th>
                <th>Old Values</th>
                <th>New Values</th>
                <th>Changed By</th>
                <th>Changed At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($audits as $inventory)
                @foreach($inventory->audits as $audit)
                    <tr>
                        <td>{{ $inventory->id }}</td>
                        <td>{{ $audit->event }}</td>
                        <td>{{ json_encode($audit->old_values) }}</td>
                        <td>{{ json_encode($audit->new_values) }}</td>
                        <td>{{ $audit->user_id }}</td>
                        <td>{{ $audit->created_at }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('script')
<script>

</script>
@endsection
