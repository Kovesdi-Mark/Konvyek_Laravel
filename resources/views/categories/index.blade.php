@extends('layouts.app')

@section('title', 'Kategóriák')

@section('content')
    <h1>Kategóriák</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Új kategória</a>
    <table>
        <thead>
            <tr><th>Név</th><th>Műveletek</th></tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td class="actions">
                        <a href="{{ route('categories.show', $category) }}" class="btn">Megnéz</a>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">Szerkeszt</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="post" class="inline" onsubmit="return confirm('Biztosan törli?');">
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
