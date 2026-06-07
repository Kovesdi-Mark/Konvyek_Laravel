@extends('layouts.app')

@section('title', 'Új szerző')

@section('content')
    <h1>Új szerző</h1>
    <form method="post" action="{{ route('authors.store') }}">
        @include('authors._form')
        <button type="submit" class="btn btn-primary">Mentés</button>
        <a href="{{ route('authors.index') }}" class="btn">Mégse</a>
    </form>
@endsection
