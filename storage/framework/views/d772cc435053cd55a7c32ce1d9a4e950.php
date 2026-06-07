<?php $__env->startSection('title', 'Szerzők'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Szerzők</h1>
    <a href="<?php echo e(route('authors.create')); ?>" class="btn btn-primary">Új szerző</a>
    <table>
        <thead>
            <tr>
                <th>Név</th>
                <th>Bio</th>
                <th>Műveletek</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $authors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($author->name); ?></td>
                    <td><?php echo e(\Illuminate\Support\Str::limit($author->bio, 120)); ?></td>
                    <td class="actions">
                        <a href="<?php echo e(route('authors.show', $author)); ?>" class="btn">Megnéz</a>
                        <a href="<?php echo e(route('authors.edit', $author)); ?>" class="btn btn-warning">Szerkeszt</a>
                        <form action="<?php echo e(route('authors.destroy', $author)); ?>" method="post" class="inline" onsubmit="return confirm('Biztosan törli?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger">Töröl</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3">Nincs találat.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\Vau\konyvtar\resources\views/authors/index.blade.php ENDPATH**/ ?>