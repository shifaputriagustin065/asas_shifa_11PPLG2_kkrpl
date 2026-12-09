

<?php $__env->startSection('title', 'Jurusan PPLG - Halaman Depan'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-4">

    
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="color: #1d6fa5;">
            <?php echo e($tentang->judul ?? 'Selamat Datang Di Jurusan PPLG'); ?>

        </h2>
        <p class="mb-0" style="color: #2563eb; font-size: 14px;">
            <?php echo e($tentang->deskripsi ?? 'Saya merupakan siswa jurusan PPLG di SMKN 4 Tasikmalaya yang sedang belajar membuat dan mengembangkan website.'); ?>

        </p>
    </div>

    
    <div class="row g-4 mb-4 align-items-stretch">
        
        <div class="col-lg-4">
            <div class="p-4 rounded-3 shadow-sm text-center h-100 d-flex flex-column justify-content-center align-items-center"
                 style="background: #ffffff; border: 1px solid #bfdbfe;">
                <?php if(!empty($tentang->foto ?? null)): ?>
                    <img src="<?php echo e(asset('storage/' . $tentang->foto)); ?>"
                         alt="<?php echo e($tentang->nama ?? 'Profil PPLG'); ?>"
                         class="mb-3"
                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #93c5fd;">
                <?php else: ?>
                    <div class="mb-3 d-flex align-items-center justify-content-center fw-bold fs-2"
                         style="width: 120px; height: 120px; border-radius: 50%; background: #dbeafe; color: #1d6fa5; border: 3px solid #93c5fd;">
                        <?php echo e(strtoupper(substr($tentang->nama ?? 'P', 0, 1))); ?>

                    </div>
                <?php endif; ?>

                <h5 class="fw-bold mb-1" style="color: #1e3a8a;">
                    <?php echo e($tentang->nama ?? 'Shifa Putri'); ?>

                </h5>
                <p class="small mb-0" style="color: #2563eb;">
                    <?php echo e($tentang->jurusan ?? 'Pengembangan Perangkat Lunak dan Gim'); ?>

                </p>
            </div>
        </div>

        
        <div class="col-lg-8">
            <div class="p-4 rounded-3 shadow-sm h-100"
                 style="background: #ffffff; border: 1px solid #bfdbfe;">
                <h5 class="fw-bold mb-2" style="color: #1d6fa5;">
                    Informasi & Fasilitas Laboratorium
                </h5>
                <p class="mb-4" style="color: #1e3a8a; font-size: 14px; line-height: 1.65;">
                    <?php echo e($tentang->bio ?? 'Jurusan PPLG membekali siswa dengan keterampilan pengembangan perangkat lunak, pembuatan aplikasi, dan pengembangan gim.'); ?>

                </p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 h-100" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                            <div class="fw-bold mb-1" style="color: #1d6fa5;">Komputer</div>
                            <div class="small" style="color: #1e3a8a;">Praktikum pemrograman & aplikasi</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 h-100" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                            <div class="fw-bold mb-1" style="color: #1d6fa5;">Akses Internet</div>
                            <div class="small" style="color: #1e3a8a;">Koneksi belajar & riset teknologi</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 h-100" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                            <div class="fw-bold mb-1" style="color: #1d6fa5;">Perangkat Belajar</div>
                            <div class="small" style="color: #1e3a8a;">Modul & media pembelajaran PPLG</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="p-4 rounded-3 shadow-sm" style="background: #ffffff; border: 1px solid #bfdbfe;">
        <h5 class="fw-bold mb-3" style="color: #1d6fa5;">Daftar Guru PPLG</h5>

        <div class="table-responsive rounded-2 overflow-hidden" style="border: 1px solid #bfdbfe;">
            <table class="table align-middle mb-0" style="background: #ffffff; color: #1e3a8a;">
                <thead style="background: #1d6fa5; color: #ffffff;">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $gurus ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($i + 1); ?></td>
                            <td class="fw-semibold"><?php echo e($guru->nama_guru ?? $guru->nama ?? '-'); ?></td>
                            <td><?php echo e($guru->nama_mapel ?? $guru->mapel ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="text-center py-3">Belum ada data guru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/halaman-depan.blade.php ENDPATH**/ ?>