@extends('layouts.app')

@section('content')
<h2>Edit Pet</h2>

<form action="{{ route('pets.update', $pet->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <label>ID</label>
        <input type="text" class="form-control" name="id" value="{{ $pet->id ?? '' }}" readonly>
    </div>
    <div class="mb-2">
        <input type="text" name="breed_name" class="form-control" value="{{ old('breed_name', $pet->breed_name) }}">
        @error('breed_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-2">
        <input type="text" name="animal_type" class="form-control" value="{{ old('animal_type', $pet->animal_type) }}">
        @error('animal_type') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-2">
        <input type="text" name="origin_country" class="form-control" value="{{ old('origin_country', $pet->origin_country) }}">
        @error('origin_country') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-2">
        <input type="number" name="lifespan" class="form-control" value="{{ old('lifespan', $pet->lifespan) }}">
        @error('lifespan') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
 
    <button type="submit" class="btn btn-primary">Update Pet</button>
</form>
@endsection