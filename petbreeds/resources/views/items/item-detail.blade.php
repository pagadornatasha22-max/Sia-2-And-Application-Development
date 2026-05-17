@extends('layouts.app')

@section('title', $item['name'])

@section('content')
<div class="container">
    <div class="card breed">
        <img src="/images/{{ $item['image'] }}" alt="{{ $item['name'] }}">
        <h2>{{ $item['name'] }}</h2>
        <p><strong>Origin:</strong> {{ $item['origin'] }}</p>
        <p><strong>Size:</strong> {{ $item['size'] }}</p>
        <p><strong>Lifespan:</strong> {{ $item['lifespan'] }}</p>
        <p>{{ $item['description'] }}</p>
        <a class="btn" href="/items">Back to List</a>
    </div>
</div>
@endsection