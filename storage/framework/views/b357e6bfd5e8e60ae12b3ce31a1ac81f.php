

<?php $__env->startSection('title', 'Data Guru - Jurusan PPLG'); ?>

<?php $__env->startSection('content'); ?>

<div class="position-relative overflow-hidden py-4 py-md-5"
     style="background: linear-gradient(180deg, #87cbe8 0%, #6cb9de 65%, #58acd6 100%); min-height: 76vh;">

    <div class="container position-relative" style="z-index: 1;">

        
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="d-flex align-items-center justify-content-center rounded-3 bg-white shadow-sm"
                 style="width: 56px; height: 56px; border: 2px solid #1d6fa5; color: #1d6fa5; font-weight: 800; font-size: 22px;">
                PPLG
            </div>
            <div>
                <h2 class="fw-bolder mb-0" style="color: #0f172a; font-size: 30px;">
                    Data Guru
                </h2>
                <div class="fw-semibold" style="color: #154c79; font-size: 14px;">
                    Daftar guru pengajar di jurusan PPLG
                </div>
            </div>
        </div>

        
        <div class="table-responsive rounded-3 shadow" style="border: 1px solid #4a9cc7;">
            <table class="table table-bordered align-middle mb-0 text-center" style="background-color: #6ab7dc;">
                <thead>
                    <tr style="background-color: #4899c4; color: #ffffff;">
                        <th style="width: 80px; padding: 14px;">No</th>
                        <th style="padding: 14px;">Nama Guru</th>
                        <th style="padding: 14px;">Mata Pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr style="background-color: #7cc3e3; color: #0f172a; font-weight: 600;">
                            <td class="py-3"><?php echo e($index + 1); ?>.</td>
                            <td class="py-3"><?php echo e($guru->nama_guru ?? $guru->nama ?? '-'); ?></td>
                            <td class="py-3"><?php echo e($guru->nama_mapel ?? $guru->mata_pelajaran ?? $guru->mapel ?? 'Konsentrasi Keahlian'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr style="background-color: #7cc3e3; color: #0f172a;">
                            <td colspan="3" class="py-4">Belum ada data guru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/public-data-guru.blade.php ENDPATH**/ ?>