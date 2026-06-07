<?php $__env->startSection('title', 'Új könyv'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Új könyv</h1>
    <form method="post" action="<?php echo e(route('books.store')); ?>">
        <?php echo $__env->make('books._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <button type="submit" class="btn btn-primary">Mentés</button>
        <a href="<?php echo e(route('books.index')); ?>" class="btn">Mégse</a>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\Vau\konyvtar\resources\views/books/create.blade.php ENDPATH**/ ?>