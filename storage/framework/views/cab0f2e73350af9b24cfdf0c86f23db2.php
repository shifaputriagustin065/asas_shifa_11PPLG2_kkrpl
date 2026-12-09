

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-5">

    <div class="mx-auto p-4 rounded-3 shadow-sm" style="max-width: 820px; background: #ffffff; border: 1px solid #bfdbfe;">

        <h1 class="fw-bold mb-3" style="font-size: 2.3rem; color: #1d6fa5;">
            Selamat Datang, Administrator!
        </h1>

        <p class="mb-2" style="font-size: 1.05rem; color: #1e3a8a;">
            Email Anda: <strong><?php echo e(auth()->user()->email); ?></strong>
        </p>

        <p class="mb-4" style="font-size: 1.05rem; color: #2563eb;">
            Anda berhasil masuk ke sistem Jurusan PPLG SMKN 4 Tasikmalaya.
        </p>

        <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn px-4 py-2" style="background: #1d6fa5; color: #ffffff; font-weight: 600; border-radius: 6px;">
                Logout
            </button>
        </form>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/dashboard.blade.php ENDPATH**/ ?>