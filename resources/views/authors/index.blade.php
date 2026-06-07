@extends('layouts.app')

@section('title', 'Szerzők')

@section('content')
    <h1>Szerzők</h1>
    <a href="{{ route('authors.create') }}" class="btn btn-primary">Új szerző</a>
    <table>
        <thead>
            <tr>
                <th>Név</th>
                <th>Bio</th>
                <th>Műveletek</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($authors as $author)
                <tr>
                    <td>{{ $author->name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($author->bio, 120) }}</td>
                    <td class="actions">
                        <a href="{{ route('authors.show', $author) }}" class="btn">Megnéz</a>
                        <a href="{{ route('authors.edit', $author) }}" class="btn btn-warning">Szerkeszt</a>
                        <form action="{{ route('authors.destroy', $author) }}" method="post" class="inline" onsubmit="return confirm('Biztosan törli?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Töröl</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Nincs találat.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
