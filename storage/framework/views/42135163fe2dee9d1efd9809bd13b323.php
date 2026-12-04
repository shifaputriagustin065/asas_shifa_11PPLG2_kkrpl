<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'PPLG SMKN 4 Tasikmalaya'); ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #7cc4de;
        }

        /* Navbar Putih sesuai Figma */
        .navbar-custom {
            background-color: #ffffff;
            padding: 12px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            padding-right: 24px;
            border-right: 1.5px solid #cbd5e1;
            white-space: nowrap;
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            color: #0f172a;
        }

        .brand-text .brand-title {
            font-size: 18px;
            font-weight: 800;
        }

        .brand-text .brand-subtitle {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
        }

        .navbar-custom .navbar-nav {
            align-items: center;
            gap: 12px;
            margin-left: 24px;
        }

        .navbar-custom .nav-link {
            color: #0369a1;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
        }

        .navbar-custom .nav-link.active,
        .navbar-custom .nav-link:hover {
            background-color: #7cc4de;
            color: #0f172a;
        }

        /* Search bar di navbar */
        .nav-search {
            position: relative;
            width: 220px;
        }

        .nav-search input {
            width: 100%;
            background-color: #7cc4de;
            border: none;
            border-radius: 999px;
            padding: 7px 16px 7px 36px;
            font-size: 13px;
            color: #ffffff;
            outline: none;
        }

        .nav-search input::placeholder {
            color: rgba(255, 255, 255, 0.9);
        }

        .nav-search i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #ffffff;
            font-size: 14px;
        }

        .profile-btn {
            color: #0369a1;
            font-size: 24px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        @media (max-width: 991.98px) {
            .brand {
                border-right: none;
                padding-right: 0;
            }
            .navbar-custom .navbar-nav {
                align-items: flex-start;
                margin-left: 0;
                padding-top: 12px;
            }
            .nav-search {
                width: 100%;
                margin-top: 8px;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">

            <a class="brand" href="<?php echo e(url('/')); ?>">
                <img src="<?php echo e(asset('images/logo rpl.png')); ?>" alt="Logo PPLG">
                <span class="brand-text">
                    <span class="brand-title">PPLG</span>
                    <span class="brand-subtitle">SMKN 4 Tasikmalaya</span>
                </span>
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('/') ? 'active' : ''); ?>" href="<?php echo e(url('/')); ?>">
                            <i class="bi bi-house-door"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('data-guru*') ? 'active' : ''); ?>" href="<?php echo e(url('/data-guru')); ?>">
                            <i class="bi bi-person"></i> Data Guru
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('tentang*') ? 'active' : ''); ?>" href="<?php echo e(url('/tentang')); ?>">
                            <i class="bi bi-info-circle-fill"></i> Tentang
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
                    <form class="nav-search" action="<?php echo e(url('/')); ?>" method="GET">
                        <i class="bi bi-search"></i>
                        <input type="text" name="q" placeholder="Cari Informasi...">
                    </form>
                    <a href="<?php echo e(url('/login')); ?>" class="profile-btn" title="Profil / Login">
                        <i class="bi bi-person-circle"></i>
                    </a>
                </div>
            </div>

        </div>
    </nav>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/layouts/app.blade.php ENDPATH**/ ?>