<?php echo csrf_field(); ?>

<div class="form-field">
    <label for="name">Név</label>
    <input type="text" id="name" name="name" value="<?php echo e(old('name', $author->name ?? '')); ?>" required>
</div>

<div class="form-field">
    <label for="bio">Bio</label>
    <textarea id="bio" name="bio"><?php echo e(old('bio', $author->bio ?? '')); ?></textarea>
</div>
<?php /**PATH C:\Users\Admin\Desktop\Vau\konyvtar\resources\views/authors/_form.blade.php ENDPATH**/ ?>