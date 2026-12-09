<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PPLG SMKN 4 Tasikmalaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #eff6ff 0%, #87cbe8 55%, #4a9cc7 100%);
            color: #1e3a8a;
        }
        .login-card {
            width: 100%;
            max-width: 820px;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 14px 35px rgba(29, 111, 165, 0.22);
            background: #ffffff;
        }
        .login-left {
            background: linear-gradient(180deg, #1d6fa5 0%, #15537c 100%);
            color: #ffffff;
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-right {
            background: #ffffff;
            padding: 40px 36px;
        }
        .form-control {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            padding: 10px 12px;
        }
        .form-control:focus {
            background-color: #ffffff;
            border-color: #1d6fa5;
            box-shadow: 0 0 0 0.2rem rgba(29, 111, 165, 0.2);
        }
        .btn-login {
            background-color: #1d6fa5;
            border: none;
            color: #ffffff;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 10px 16px;
        }
        .btn-login:hover,
        .btn-login:focus {
            background-color: #15537c;
            color: #ffffff;
        }
        .login-footer {
            color: #64748b;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="login-card row g-0">
        
        <div class="col-md-6 login-left">
            <h2 class="fw-bolder mb-2">PPLG</h2>
            <h4 class="fw-bold mb-3">Selamat Datang!</h4>
            <p class="mb-3" style="color: #dbeafe; font-size: 14px; line-height: 1.6;">
                Sistem Informasi Jurusan Pengembangan Perangkat Lunak dan Gim SMKN 4 Tasikmalaya.
            </p>
            <p class="mb-0" style="color: #bfdbfe; font-size: 13px; line-height: 1.5;">
                Silakan login untuk mengakses informasi dan data jurusan PPLG.
            </p>
        </div>

        
        <div class="col-md-6 login-right">
            <h4 class="fw-bold mb-1" style="color: #1d6fa5;">Login Akun</h4>
            <p class="text-muted small mb-4">Masuk untuk melanjutkan ke halaman utama</p>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger py-2 small">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('login.process')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small" style="color: #1e3a8a;">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control"
                           value="<?php echo e(old('email', 'adminpplg@gmail.com')); ?>"
                           required
                           autofocus>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small" style="color: #1e3a8a;">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="••••••••"
                           required>
                </div>

                <button type="submit" class="btn btn-login w-100 rounded-2">
                    LOGIN
                </button>
            </form>

            <div class="text-center mt-4 login-footer">
                &copy; 2026 PPLG SMKN 4 Tasikmalaya
            </div>
        </div>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/auth/login.blade.php ENDPATH**/ ?>