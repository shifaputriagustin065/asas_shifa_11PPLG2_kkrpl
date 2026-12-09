

<?php $__env->startSection('title', 'Tentang / Profil Pembuat - Jurusan PPLG'); ?>

<?php $__env->startSection('content'); ?>

<div class="position-relative overflow-hidden py-4 py-md-5"
     style="background: linear-gradient(180deg, #87cbe8 0%, #6cb9de 65%, #58acd6 100%); min-height: 76vh;">

    <div class="container position-relative" style="z-index: 1;">

        
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="d-flex align-items-center justify-content-center rounded-circle text-white shadow-sm fw-bolder"
                 style="width: 52px; height: 52px; background-color: #1d6fa5; font-size: 26px;">
                i
            </div>
            <div>
                <h2 class="fw-bolder mb-0" style="color: #0f172a; font-size: 28px;">
                    Tentang / Profil Pembuat
                </h2>
                <div class="fw-semibold" style="color: #154c79; font-size: 14px;">
                    Informasi singkat mengenai pembuat website ini
                </div>
            </div>
        </div>

        
        <div class="row align-items-stretch g-4">
            <div class="col-lg-5">
                <div class="h-100 rounded-3 shadow-sm d-flex align-items-center justify-content-center p-4"
                     style="background-color: #d9eef8; border: 1px solid #9fd0e7; min-height: 250px;">
                    <?php if(!empty($tentang->foto ?? null)): ?>
                        <img src="<?php echo e(asset('storage/' . $tentang->foto)); ?>"
                             alt="<?php echo e($tentang->nama ?? 'Profil Pembuat'); ?>"
                             class="img-fluid rounded-3 shadow-sm"
                             style="max-height: 230px; object-fit: cover;">
                    <?php else: ?>
                        <div class="text-center">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bolder text-white mb-2"
                                 style="width: 76px; height: 76px; background-color: #1d6fa5; font-size: 30px;">
                                <?php echo e(strtoupper(substr($tentang->nama ?? 'Shifa Putri', 0, 1))); ?>

                            </div>
                            <div class="fw-bold" style="color: #1d6fa5;">SMKN 4 Tasikmalaya</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="p-4 rounded-3 shadow-sm mb-3"
                     style="background-color: #eef7fc; border: 1px solid #9fd0e7; color: #0f172a;">
                    <h4 class="fw-bolder mb-3" style="color: #0f172a;">
                        <?php echo e($tentang->nama ?? 'Shifa Putri'); ?>

                    </h4>
                    <div class="mb-2 fw-semibold">
                        <span style="color: #1d6fa5;">Kelas :</span>
                        <?php echo e($tentang->kelas ?? 'XI PPLG 2'); ?>

                    </div>
                    <div class="mb-2 fw-semibold">
                        <span style="color: #1d6fa5;">Jurusan :</span>
                        <?php echo e($tentang->jurusan ?? 'Pengembangan Perangkat Lunak dan Gim (PPLG)'); ?>

                    </div>
                    <div class="fw-semibold">
                        <span style="color: #1d6fa5;">Kontak :</span>
                        <?php echo e($tentang->kontak ?? 'Shifaputriagustin2@gmail.com'); ?>

                    </div>
                </div>

                <div class="p-4 rounded-3 shadow-sm"
                     style="background-color: #84c5e4; border: 1px solid #59a8d0; color: #0f172a;">
                    <p class="mb-0 fw-semibold" style="line-height: 1.6;">
                        <?php echo e($tentang->deskripsi ?? 'Saya merupakan siswa jurusan PPLG yang sedang belajar membuat dan mengembangkan website.'); ?>

                    </p>
                </div>
            </div>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/public-tentang.blade.php ENDPATH**/ ?>