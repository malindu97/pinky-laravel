@extends('layouts.admin')

@section('title', 'Brands')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Brands</h2>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-primary">Add Brand</a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Products Count</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $brand)
                    <tr>
                        <td>{{ $brand->brand_id }}</td>
                        <td>{{ $brand->brand_title }}</td>
                        <td>{{ Str::limit($brand->brand_description, 50) }}</td>
                        <td>{{ $brand->products_count }}</td>
                        <td>
                            <a href="{{ route('admin.brands.edit', $brand->brand_id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.brands.destroy', $brand->brand_id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No brands found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{ $brands->links() }}
</div>
@endsection


