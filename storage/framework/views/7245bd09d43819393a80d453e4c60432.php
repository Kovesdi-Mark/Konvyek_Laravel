<?php echo csrf_field(); ?>

<div class="form-field">
    <label for="title">Cím</label>
    <input type="text" id="title" name="title" value="<?php echo e(old('title', $book->title ?? '')); ?>" required>
</div>

<div class="form-field">
    <label for="isbn">ISBN</label>
    <input type="text" id="isbn" name="isbn" value="<?php echo e(old('isbn', $book->isbn ?? '')); ?>" required>
</div>

<div class="form-field">
    <label for="price">Ár</label>
    <input type="number" step="0.01" id="price" name="price" value="<?php echo e(old('price', $book->price ?? '')); ?>" required>
</div>

<div class="form-field">
    <label for="description">Leírás</label>
    <textarea id="description" name="description"><?php echo e(old('description', $book->description ?? '')); ?></textarea>
</div>

<div class="form-field">
    <label for="author_id">Szerző</label>
    <select id="author_id" name="author_id" required>
        <option value="">---válassz---</option>
        <?php $__currentLoopData = $authors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($author->id); ?>" <?php if(old('author_id', $book->author_id ?? null) == $author->id): echo 'selected'; endif; ?>><?php echo e($author->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="form-field">
    <label for="publisher_id">Kiadó</label>
    <select id="publisher_id" name="publisher_id">
        <option value="">---válassz---</option>
        <?php $__currentLoopData = $publishers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $publisher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($publisher->id); ?>" <?php if(old('publisher_id', $book->publisher_id ?? null) == $publisher->id): echo 'selected'; endif; ?>><?php echo e($publisher->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="form-field">
    <label for="category_id">Kategória</label>
    <select id="category_id" name="category_id">
        <option value="">---válassz---</option>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $book->category_id ?? null) == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<?php /**PATH C:\Users\Admin\Desktop\Vau\konyvtar\resources\views/books/_form.blade.php ENDPATH**/ ?>