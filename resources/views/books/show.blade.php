@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <h1>{{ $book->title }}</h1>
    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
    <p><strong>Ár:</strong> ${{ $book->price }}</p>
    <p><strong>Leírás:</strong> {{ $book->description }}</p>

    @if ($book->author)
        <h2>Szerző: {{ $book->author->name }}</h2>
        <p><strong>Bio:</strong> {{ $book->author->bio }}</p>
    @endif

    @if ($book->publisher)
        <p><strong>Kiadó:</strong> {{ $book->publisher->name }}</p>
    @endif

    @if ($book->category)
        <p><strong>Kategória:</strong> {{ $book->category->name }}</p>
    @endif

    <p>
        <a href="{{ route('books.index') }}" class="btn">Vissza</a>
        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Szerkeszt</a>
    </p>
@endsection
