@extends('layouts.app')

@section('title', $author->name)

@section('content')
    <h1>{{ $author->name }}</h1>
    <p><strong>Bio:</strong> {{ $author->bio }}</p>
    <p>
        <a href="{{ route('authors.index') }}" class="btn">Vissza</a>
        <a href="{{ route('authors.edit', $author) }}" class="btn btn-warning">Szerkeszt</a>
    </p>
@endsection
