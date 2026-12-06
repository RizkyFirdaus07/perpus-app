<?php $__env->startSection('title', $judul); ?>

<?php $__env->startSection('content'); ?>

    <h1>Selamat datang di <?php echo e($judul); ?></h1>

    <p>
        Ini adalah halaman utama aplikasi yang sedang dibangun
        pada mata kuliah Pemrograman Web II.
    </p>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\perpus-app-main\resources\views/home.blade.php ENDPATH**/ ?>