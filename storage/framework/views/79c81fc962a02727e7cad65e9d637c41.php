<?php $__env->startSection('title', 'Könyv szerkesztése'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Könyv szerkesztése</h1>
    <form method="post" action="<?php echo e(route('books.update', $book)); ?>">
        <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('books._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <button type="submit" class="btn btn-primary">Frissítés</button>
        <a href="<?php echo e(route('books.index')); ?>" class="btn">Mégse</a>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\Vau\konyvtar\resources\views/books/edit.blade.php ENDPATH**/ ?>