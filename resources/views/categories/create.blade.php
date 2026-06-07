@extends('layouts.app')

@section('title', 'Új kategória')

@section('content')
    <h1>Új kategória</h1>
    <form method="post" action="{{ route('categories.store') }}">
        @include('categories._form')
        <button type="submit" class="btn btn-primary">Mentés</button>
        <a href="{{ route('categories.index') }}" class="btn">Mégse</a>
    </form>
@endsection
