@extends('layouts.app')

@section('title', 'Szerző szerkesztése')

@section('content')
    <h1>Szerző szerkesztése</h1>
    <form method="post" action="{{ route('authors.update', $author) }}">
        @method('PUT')
        @include('authors._form')
        <button type="submit" class="btn btn-primary">Frissítés</button>
        <a href="{{ route('authors.index') }}" class="btn">Mégse</a>
    </form>
@endsection
