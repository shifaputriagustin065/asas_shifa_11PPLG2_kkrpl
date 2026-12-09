<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - PPLG SMKN 4 Tasikmalaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            background-color: #eff6ff;
            color: #1e3a8a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }
        .navbar-custom {
            background-color: #1d6fa5;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: #ffffff;
            font-weight: 600;
        }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #dbeafe;
        }
        main {
            flex: 1 0 auto;
            width: 100%;
        }
        footer {
            background-color: #dbeafe;
            color: #1e40af;
            width: 100%;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('halaman-depan')); ?>">My PPLG</a>
            <div class="d-flex gap-3">
                <?php
                    $isAdminPage = request()->is('dashboard*', 'data-guru*', 'guru*', 'tentang*');$isBerandaUmum = request()->routeIs('halaman-depan', 'pplg.figma');
                ?>

                <?php if($isAdminPage): ?>
                    <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"
                       href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    <a class="nav-link <?php echo e(request()->routeIs('data-guru', 'guru.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('data-guru')); ?>">Data Guru</a>
                    <a class="nav-link <?php echo e(request()->routeIs('tentang', 'tentang.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('tentang')); ?>">Tentang</a>
                <?php else: ?>
                    <a class="nav-link <?php echo e($isBerandaUmum ? 'active' : ''); ?>"
                       href="<?php echo e($isBerandaUmum ? '#section-beranda' : route('halaman-depan')); ?>">Dashboard</a>
                    <a class="nav-link"
                       href="<?php echo e($isBerandaUmum ? '#section-data-guru' : route('halaman-depan') . '#section-data-guru'); ?>">Data Guru</a>
                    <a class="nav-link"
                       href="<?php echo e($isBerandaUmum ? '#section-tentang' : route('halaman-depan') . '#section-tentang'); ?>">Tentang</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="text-center py-3">
        &copy; 2026 PPLG SMKN 4 Tasikmalaya. All Rights Reserved.
    </footer>

</body>
</html><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/layouts/app.blade.php ENDPATH**/ ?>