@extends('layouts.app')

@section('content')
<h2>Add New Pet</h2>

<form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-2">
        <label>ID</label>
        <input type="text" class="form-control" name="id" value="{{ $pet->id ?? '' }}" readonly>
    </div>
    <div class="mb-2">
        <input type="text" name="breed_name" class="form-control" placeholder="Breed Name" value="{{ old('breed_name') }}">
        @error('breed_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-2">
        <input type="text" name="animal_type" class="form-control" placeholder="Animal Type" value="{{ old('animal_type') }}">
        @error('animal_type') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-2">
        <input type="text" name="origin_country" class="form-control" placeholder="Origin Country" value="{{ old('origin_country') }}">
        @error('origin_country') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-2">
        <input type="number" name="lifespan" class="form-control" placeholder="Lifespan" value="{{ old('lifespan') }}">
        @error('lifespan') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    
    <button type="submit" class="btn btn-success">Add Pet</button>
</form>
@endsection