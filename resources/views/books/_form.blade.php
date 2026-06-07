@csrf

<div class="form-field">
    <label for="title">Cím</label>
    <input type="text" id="title" name="title" value="{{ old('title', $book->title ?? '') }}" required>
</div>

<div class="form-field">
    <label for="isbn">ISBN</label>
    <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" required>
</div>

<div class="form-field">
    <label for="price">Ár</label>
    <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $book->price ?? '') }}" required>
</div>

<div class="form-field">
    <label for="description">Leírás</label>
    <textarea id="description" name="description">{{ old('description', $book->description ?? '') }}</textarea>
</div>

<div class="form-field">
    <label for="author_id">Szerző</label>
    <select id="author_id" name="author_id" required>
        <option value="">---válassz---</option>
        @foreach ($authors as $author)
            <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id ?? null) == $author->id)>{{ $author->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-field">
    <label for="publisher_id">Kiadó</label>
    <select id="publisher_id" name="publisher_id">
        <option value="">---válassz---</option>
        @foreach ($publishers as $publisher)
            <option value="{{ $publisher->id }}" @selected(old('publisher_id', $book->publisher_id ?? null) == $publisher->id)>{{ $publisher->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-field">
    <label for="category_id">Kategória</label>
    <select id="category_id" name="category_id">
        <option value="">---válassz---</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id ?? null) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
</div>
