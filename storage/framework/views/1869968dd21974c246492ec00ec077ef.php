

<?php $__env->startSection('title', 'Tentang - PPLG SMKN 4 Tasikmalaya'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .tentang-section {
        background-color: #82c8df;
        min-height: calc(100vh - 70px);
        padding: 40px 60px 60px;
    }

    .tentang-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .tentang-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }

    .tentang-header-icon {
        width: 72px;
        height: 72px;
        background-color: #046899;
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .tentang-header-text h2 {
        color: #0f172a;
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 2px;
    }

    .tentang-header-text p {
        color: #0f172a;
        font-size: 17px;
        font-weight: 600;
        margin: 0;
    }

    .profil-card {
        background-color: #ffffff;
        border-radius: 14px;
        padding: 36px 40px;
        max-width: 780px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    }

    .profil-top {
        display: flex;
        align-items: center;
        gap: 32px;
        margin-bottom: 28px;
    }

    .profil-avatar {
        width: 165px;
        height: 165px;
        background-color: #a9d6ea;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        font-size: 92px;
        flex-shrink: 0;
    }

    .profil-divider {
        width: 2px;
        height: 165px;
        background-color: #94a3b8;
        flex-shrink: 0;
    }

    .profil-info {
        color: #0f172a;
    }

    .profil-info h3 {
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 12px;
    }

    .profil-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .profil-item i {
        font-size: 20px;
        margin-top: 1px;
        flex-shrink: 0;
    }

    .profil-bio-box {
        background-color: #d6eef8;
        border-radius: 10px;
        padding: 22px 26px;
        color: #0f172a;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.45;
    }

    @media (max-width: 768px) {
        .tentang-section {
            padding: 25px 16px 40px;
        }

        .profil-card {
            padding: 24px 20px;
        }

        .profil-top {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }

        .profil-divider {
            width: 100%;
            height: 2px;
        }
    }
</style>

<div class="tentang-section">
    <div class="tentang-container">

        <div class="tentang-header">
            <div class="tentang-header-icon">i</div>
            <div class="tentang-header-text">
                <h2>Tentang Saya</h2>
                <p>Informasi singkat mengenai pembuat website ini</p>
            </div>
        </div>

        <div class="profil-card">
            <div class="profil-top">
                <div class="profil-avatar">
                    <i class="bi bi-person"></i>
                </div>

                <div class="profil-divider"></div>

                <div class="profil-info">
                    <h3>Shifa Putri</h3>

                    <div class="profil-item">
                        <i class="bi bi-mortarboard"></i>
                        <span><strong>Kelas :</strong> XI PPLG 2</span>
                    </div>

                    <div class="profil-item">
                        <i class="bi bi-briefcase"></i>
                        <span><strong>Jurusan :</strong> Pengembangan Perangkat Lunak dan Gim</span>
                    </div>

                    <div class="profil-item">
                        <i class="bi bi-building"></i>
                        <span><strong>Kontak  :</strong> Shifaputriagustin065@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="profil-bio-box">
                Saya merupakan siswa jurusan PPLG di SMKN 4 Tasikmalaya yang sedang belajar membuat dan mengembangkan website.
            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/tentang.blade.php ENDPATH**/ ?>