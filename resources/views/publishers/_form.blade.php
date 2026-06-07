@csrf

<div class="form-field">
    <label for="name">Név</label>
    <input type="text" id="name" name="name" value="{{ old('name', $publisher->name ?? '') }}" required>
</div>
