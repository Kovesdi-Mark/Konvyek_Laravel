@extends('layouts.app')

@section('title', 'Új kiadó')

@section('content')
    <h1>Új kiadó</h1>
    <form method="post" action="{{ route('publishers.store') }}">
        @include('publishers._form')
        <button type="submit" class="btn btn-primary">Mentés</button>
        <a href="{{ route('publishers.index') }}" class="btn">Mégse</a>
    </form>
@endsection
