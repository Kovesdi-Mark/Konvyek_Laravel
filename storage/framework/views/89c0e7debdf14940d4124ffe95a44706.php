<?php $__env->startSection('title', 'Új szerző'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Új szerző</h1>
    <form method="post" action="<?php echo e(route('authors.store')); ?>">
        <?php echo $__env->make('authors._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <button type="submit" class="btn btn-primary">Mentés</button>
        <a href="<?php echo e(route('authors.index')); ?>" class="btn">Mégse</a>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\Vau\konyvtar\resources\views/authors/create.blade.php ENDPATH**/ ?>