@extends('layouts.app')

@section('content')
<h2>Pet Details</h2>

<table class="table table-striped">
    <tr>
        <th>ID:</th>
        <td>{{ $pet->id }}</td>
    </tr>
    <tr>
        <th>Breed Name:</th>
        <td>{{ $pet->breed_name }}</td>
    </tr>
    <tr>
        <th>Animal Type:</th>
        <td>{{ $pet->animal_type }}</td>
    </tr>
    <tr>
        <th>Origin Country:</th>
        <td>{{ $pet->origin_country }}</td>
    </tr>
    <tr>
        <th>Lifespan:</th>
        <td>{{ $pet->lifespan }}</td>
    </tr>
</table>

<a href="{{ route('pets.index') }}" class="btn btn-secondary">Back to List</a>
@endsection