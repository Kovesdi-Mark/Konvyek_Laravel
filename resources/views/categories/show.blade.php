@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <h1>{{ $category->name }}</h1>
    <p>
        <a href="{{ route('categories.index') }}" class="btn">Vissza</a>
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">Szerkeszt</a>
    </p>
@endsection
