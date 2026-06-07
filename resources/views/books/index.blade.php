@extends('layouts.app')

@section('title', 'Könyvek')

@section('content')
    <h1>Könyvek</h1>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Új könyv</a>

    <form method="get" class="filters">
        <label>
            Szerző:
            <select name="author">
                <option value="">Mind</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}" @selected(request('author') == $author->id)>{{ $author->name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Kiadó:
            <select name="publisher">
                <option value="">Mind</option>
                @foreach ($publishers as $publisher)
                    <option value="{{ $publisher->id }}" @selected(request('publisher') == $publisher->id)>{{ $publisher->name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Kategória:
            <select name="category">
                <option value="">Mind</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="btn">Szűrés</button>
        <a href="{{ route('books.index') }}" class="btn">Mégse</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Cím</th>
                <th>ISBN</th>
                <th>Ár</th>
                <th>Leírás</th>
                <th>Szerző</th>
                <th>Kiadó</th>
                <th>Kategória</th>
                <th>Műveletek</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->isbn }}</td>
                    <td>{{ $book->price }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($book->description, 100) }}</td>
                    <td>{{ $book->author?->name }}</td>
                    <td>{{ $book->publisher?->name }}</td>
                    <td>{{ $book->category?->name }}</td>
                    <td class="actions">
                        <a href="{{ route('books.show', $book) }}" class="btn">Megnéz</a>
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Szerkeszt</a>
                        <form action="{{ route('books.destroy', $book) }}" method="post" class="inline" onsubmit="return confirm('Biztosan törli?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Töröl</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">Nincs találat.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
