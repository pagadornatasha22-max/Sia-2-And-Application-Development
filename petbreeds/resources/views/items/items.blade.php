@extends('layouts.app')

@section('title', 'Dog Breed List')

@section('content')
<input type="text" id="searchInput" placeholder="Search dog breed..." onkeyup="searchBreed()">

<div class="container">
@foreach($items as $item)
    <div class="card breed">
        <img src="/images/{{ $item['image'] }}" alt="{{ $item['name'] }}">
        <h3>{{ $item['name'] }}</h3>
        <a class="btn" href="/items/{{ $item['id'] }}">View Details</a>
    </div>
@endforeach
</div>
@endsection