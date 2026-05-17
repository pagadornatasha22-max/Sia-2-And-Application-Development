@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-left side">Pet Breed List</h2>

    

    <div class="mb-3 d-flex justify-content-between">
        <form action="{{ route('pets.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Search by breed or type">
            <button type="submit" class="btn btn-outline-primary me-2">Search</button>
            <a href="{{ route('pets.index') }}" class="btn btn-outline-secondary">Clear</a>
        </form>
        <a href="{{ route('pets.create') }}" class="btn btn-success">Add New Pet</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Breed Name</th>
                    <th>Animal Type</th>
                    <th>Origin Country</th>
                    <th>Lifespan</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pets as $pet)
                <tr>
                    <td>{{ $pet->id }}</td>
                    <td>{{ $pet->breed_name }}</td>
                    <td>{{ $pet->animal_type }}</td>
                    <td>{{ $pet->origin_country }}</td>
                    <td>{{ $pet->lifespan }}</td>
                    <td>
                        <a href="{{ route('pets.show', $pet->id) }}" class="btn btn-info btn-sm">View Details</a>
                        <a href="{{ route('pets.edit', $pet->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">No pets found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $pets->links() }}
    </div>
</div>
@endsection 