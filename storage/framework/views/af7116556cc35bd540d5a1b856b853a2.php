<?php $__env->startSection('title', 'Könyvek'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Könyvek</h1>
    <a href="<?php echo e(route('books.create')); ?>" class="btn btn-primary">Új könyv</a>

    <form method="get" class="filters">
        <label>
            Szerző:
            <select name="author">
                <option value="">Mind</option>
                <?php $__currentLoopData = $authors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($author->id); ?>" <?php if(request('author') == $author->id): echo 'selected'; endif; ?>><?php echo e($author->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <label>
            Kiadó:
            <select name="publisher">
                <option value="">Mind</option>
                <?php $__currentLoopData = $publishers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $publisher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($publisher->id); ?>" <?php if(request('publisher') == $publisher->id): echo 'selected'; endif; ?>><?php echo e($publisher->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <label>
            Kategória:
            <select name="category">
                <option value="">Mind</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>" <?php if(request('category') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <button type="submit" class="btn">Szűrés</button>
        <a href="<?php echo e(route('books.index')); ?>" class="btn">Mégse</a>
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
            <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($book->title); ?></td>
                    <td><?php echo e($book->isbn); ?></td>
                    <td><?php echo e($book->price); ?></td>
                    <td><?php echo e(\Illuminate\Support\Str::limit($book->description, 100)); ?></td>
                    <td><?php echo e($book->author?->name); ?></td>
                    <td><?php echo e($book->publisher?->name); ?></td>
                    <td><?php echo e($book->category?->name); ?></td>
                    <td class="actions">
                        <a href="<?php echo e(route('books.show', $book)); ?>" class="btn">Megnéz</a>
                        <a href="<?php echo e(route('books.edit', $book)); ?>" class="btn btn-warning">Szerkeszt</a>
                        <form action="<?php echo e(route('books.destroy', $book)); ?>" method="post" class="inline" onsubmit="return confirm('Biztosan törli?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger">Töröl</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8">Nincs találat.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\Vau\konyvtar\resources\views/books/index.blade.php ENDPATH**/ ?>