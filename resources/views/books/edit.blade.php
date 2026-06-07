@extends('layouts.app')

@section('title', 'Könyv szerkesztése')

@section('content')
    <h1>Könyv szerkesztése</h1>
    <form method="post" action="{{ route('books.update', $book) }}">
        @method('PUT')
        @include('books._form')
        <button type="submit" class="btn btn-primary">Frissítés</button>
        <a href="{{ route('books.index') }}" class="btn">Mégse</a>
    </form>
@endsection
