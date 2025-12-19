@extends('layouts.admin')

@section('title', 'Businesses')

@section('content')
<div class="container">
    <h2 class="mb-4">All Businesses</h2>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Business Name</th>
                    <th>Owner</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($businesses as $business)
                    <tr>
                        <td>{{ $business->business_id }}</td>
                        <td>{{ $business->business_name }}</td>
                        <td>{{ $business->owner_name }}</td>
                        <td>{{ $business->email }}</td>
                        <td>{{ $business->phone }}</td>
                        <td>
                            <span class="badge bg-{{ $business->status == 'approved' ? 'success' : ($business->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($business->status) }}
                            </span>
                        </td>
                        <td>
                            @if($business->status == 'pending')
                                <form action="{{ route('admin.businesses.approve', $business->business_id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                </form>
                                <form action="{{ route('admin.businesses.reject', $business->business_id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.businesses.destroy', $business->business_id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No businesses found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{ $businesses->links() }}
</div>
@endsection


