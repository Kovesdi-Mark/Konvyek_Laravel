@extends('layouts.app')

@section('title', $publisher->name)

@section('content')
    <h1>{{ $publisher->name }}</h1>
    <p>
        <a href="{{ route('publishers.index') }}" class="btn">Vissza</a>
        <a href="{{ route('publishers.edit', $publisher) }}" class="btn btn-warning">Szerkeszt</a>
    </p>
@endsection
