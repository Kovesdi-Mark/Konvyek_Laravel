<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Book Library'); ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 0; background: #f7f7f9; color: #222; }
        nav { background: #0F3B66; color: #fff; padding: 14px 24px; display: flex; gap: 18px; }
        nav a { color: #fff; text-decoration: none; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        th, td { padding: 10px 12px; border-bottom: 1px solid #eee; text-align: left; vertical-align: top; }
        th { background: #f0f2f5; font-weight: 600; }
        form.inline { display: inline; }
        .btn, button { display: inline-block; padding: 6px 12px; border: 1px solid #ccc; background: #fff; cursor: pointer; text-decoration: none; color: #222; border-radius: 4px; font-size: 14px; }
        .btn-primary { background: #0F3B66; color: #fff; border-color: #0F3B66; }
        .btn-warning { background: #E2A829; color: #fff; border-color: #E2A829; }
        .btn-danger  { background: #c0392b; color: #fff; border-color: #c0392b; }
        .actions a, .actions button { margin-right: 4px; }
        .filters { background: #fff; padding: 14px; border-radius: 6px; margin: 14px 0; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .filters label { margin-right: 14px; }
        .form-field { margin-bottom: 12px; }
        .form-field label { display: block; font-weight: 500; margin-bottom: 4px; }
        .form-field input[type=text], .form-field input[type=number], .form-field textarea, .form-field select {
            width: 100%; max-width: 500px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font: inherit;
        }
        .form-field textarea { min-height: 80px; }
        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .alert-success { background: #e6f6e6; color: #1f5e1f; border: 1px solid #b6e2b6; }
        .alert-error { background: #fdecea; color: #862218; border: 1px solid #f5b5ad; }
        .alert-error ul { margin: 4px 0 0 18px; padding: 0; }
    </style>
</head>
<body>
    <nav>
        <a href="<?php echo e(route('home')); ?>">Főoldal</a>
        <a href="<?php echo e(route('books.index')); ?>">Könyvek</a>
        <a href="<?php echo e(route('authors.index')); ?>">Szerzők</a>
        <a href="<?php echo e(route('publishers.index')); ?>">Kiadók</a>
        <a href="<?php echo e(route('categories.index')); ?>">Kategóriák</a>
    </nav>
    <main>
        <?php if(session('status')): ?>
            <div class="alert alert-success"><?php echo e(session('status')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-error">
                <strong>Hibák:</strong>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH C:\Users\Admin\Desktop\Vau\konyvtar\resources\views/layouts/app.blade.php ENDPATH**/ ?>