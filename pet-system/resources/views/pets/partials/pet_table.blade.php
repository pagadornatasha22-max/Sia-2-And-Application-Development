<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Photo</th>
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
            <td>
                @if($pet->photo)
                    <img src="{{ asset('storage/photos/'.$pet->photo) }}" width="80">
                @else
                    N/A
                @endif
            </td>
            <td>{{ $pet->breed_name }}</td>
            <td>{{ $pet->animal_type }}</td>
            <td>{{ $pet->origin_country }}</td>
            <td>{{ $pet->lifespan }}</td>
            <td>
                <a href="{{ route('pets.edit', $pet->id) }}" class="btn btn-primary btn-sm">Edit</a>
                <a href="{{ route('pets.destroy', $pet->id) }}" class="btn btn-danger btn-sm delete-btn">Delete</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">No pets found</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $pets->links() }}