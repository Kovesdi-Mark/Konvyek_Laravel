@extends('layouts.app')

@section('title', 'Kategória szerkesztése')

@section('content')
    <h1>Kategória szerkesztése</h1>
    <form method="post" action="{{ route('categories.update', $category) }}">
        @method('PUT')
        @include('categories._form')
        <button type="submit" class="btn btn-primary">Frissítés</button>
        <a href="{{ route('categories.index') }}" class="btn">Mégse</a>
    </form>
@endsection
