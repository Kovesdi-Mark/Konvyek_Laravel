<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Könyvek listája szűréssel szerző / kiadó / kategória szerint.
     */
    public function index(Request $request)
    {
        $books = Book::with(['author', 'publisher', 'category'])
            ->when($request->filled('author'), fn ($q) => $q->where('author_id', $request->author))
            ->when($request->filled('publisher'), fn ($q) => $q->where('publisher_id', $request->publisher))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->orderBy('title')
            ->get();

        $authors = Author::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'authors', 'publishers', 'categories'));
    }

    public function create()
    {
        $authors = Author::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('authors', 'publishers', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateBook($request);
        Book::create($data);

        return redirect()->route('books.index')->with('status', 'Könyv létrehozva.');
    }

    public function show(Book $book)
    {
        $book->load(['author', 'publisher', 'category']);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $authors = Author::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'authors', 'publishers', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validateBook($request);
        $book->update($data);

        return redirect()->route('books.index')->with('status', 'Könyv frissítve.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('status', 'Könyv törölve.');
    }

    /**
     * Közös validáció a store és update műveletekhez.
     */
    private function validateBook(Request $request): array
    {
        return $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'isbn'         => ['required', 'string', 'max:13'],
            'price'        => ['required', 'numeric', 'min:0'],
            'description'  => ['nullable', 'string'],
            'cover_url'    => ['nullable', 'string', 'max:255'],
            'author_id'    => ['required', 'exists:authors,id'],
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'category_id'  => ['nullable', 'exists:categories,id'],
        ]);
    }
}
