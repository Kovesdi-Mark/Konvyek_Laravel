@extends('layouts.app')

@section('title', 'Kiadók')

@section('content')
    <h1>Kiadók</h1>
    <a href="{{ route('publishers.create') }}" class="btn btn-primary">Új kiadó</a>
    <table>
        <thead>
            <tr><th>Név</th><th>Műveletek</th></tr>
        </thead>
        <tbody>
            @forelse ($publishers as $publisher)
                <tr>
                    <td>{{ $publisher->name }}</td>
                    <td class="actions">
                        <a href="{{ route('publishers.show', $publisher) }}" class="btn">Megnéz</a>
                        <a href="{{ route('publishers.edit', $publisher) }}" class="btn btn-warning">Szerkeszt</a>
                        <form action="{{ route('publishers.destroy', $publisher) }}" method="post" class="inline" onsubmit="return confirm('Biztosan törli?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Töröl</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2">Nincs találat.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
