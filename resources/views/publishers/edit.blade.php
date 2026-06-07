@extends('layouts.app')

@section('title', 'Kiadó szerkesztése')

@section('content')
    <h1>Kiadó szerkesztése</h1>
    <form method="post" action="{{ route('publishers.update', $publisher) }}">
        @method('PUT')
        @include('publishers._form')
        <button type="submit" class="btn btn-primary">Frissítés</button>
        <a href="{{ route('publishers.index') }}" class="btn">Mégse</a>
    </form>
@endsection
