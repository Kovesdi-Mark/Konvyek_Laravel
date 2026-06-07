@csrf

<div class="form-field">
    <label for="name">Név</label>
    <input type="text" id="name" name="name" value="{{ old('name', $author->name ?? '') }}" required>
</div>

<div class="form-field">
    <label for="bio">Bio</label>
    <textarea id="bio" name="bio">{{ old('bio', $author->bio ?? '') }}</textarea>
</div>
