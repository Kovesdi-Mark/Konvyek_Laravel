<?php $__env->startSection('title', 'Kategóriák'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Kategóriák</h1>
    <a href="<?php echo e(route('categories.create')); ?>" class="btn btn-primary">Új kategória</a>
    <table>
        <thead>
            <tr><th>Név</th><th>Műveletek</th></tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($category->name); ?></td>
                    <td class="actions">
                        <a href="<?php echo e(route('categories.show', $category)); ?>" class="btn">Megnéz</a>
                        <a href="<?php echo e(route('categories.edit', $category)); ?>" class="btn btn-warning">Szerkeszt</a>
                        <form action="<?php echo e(route('categories.destroy', $category)); ?>" method="post" class="inline" onsubmit="return confirm('Biztosan törli?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger">Töröl</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="2">Nincs találat.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\Vau\konyvtar\resources\views/categories/index.blade.php ENDPATH**/ ?>