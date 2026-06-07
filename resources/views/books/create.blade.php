@extends('layouts.app')

@section('title', 'Új könyv')

@section('content')
    <h1>Új könyv</h1>
    <form method="post" action="{{ route('books.store') }}">
        @include('books._form')
        <button type="submit" class="btn btn-primary">Mentés</button>
        <a href="{{ route('books.index') }}" class="btn">Mégse</a>
    </form>
@endsection
