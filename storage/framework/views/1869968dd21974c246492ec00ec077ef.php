

<?php $__env->startSection('title', 'Tentang Saya'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-4">

    <div class="text-center mb-4">
        <h2 class="fw-bold mb-1" style="color:#1d6fa5;">
            TENTANG SAYA
        </h2>
        <p class="mb-0" style="font-size:14px; color:#2563eb;">
            Informasi singkat mengenai pembuat website ini
        </p>
    </div>

    <div class="table-responsive rounded-3 shadow-sm" style="border:1px solid #bfdbfe;">
        <table class="table align-middle mb-0" style="background:#ffffff; color:#1e3a8a;">
            <thead style="background:#1d6fa5; color:#ffffff;">
                <tr>
                    <th style="width:55px;">No</th>
                    <th style="width:85px;">Foto</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Kontak</th>
                    <th>Deskripsi Diri</th>
                    <th style="width:90px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <?php if(!empty($tentang?->foto)): ?>
                            <img
                                src="<?php echo e(asset('storage/' . $tentang->foto)); ?>"
                                alt="<?php echo e($tentang->nama ?? 'Shifa Putri'); ?>"
                                style="width:46px; height:46px; object-fit:cover; border-radius:50%; border:2px solid #93c5fd;">
                        <?php else: ?>
                            <div style="width:46px; height:46px; background:#dbeafe; color:#1d6fa5; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:18px; font-weight:700;">
                                <?php echo e(strtoupper(substr($tentang->nama ?? 'S', 0, 1))); ?>

                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="fw-semibold"><?php echo e($tentang->nama ?? 'Shifa Putri'); ?></td>
                    <td><?php echo e($tentang->kelas ?? 'XI PPLG 2'); ?></td>
                    <td><?php echo e($tentang->jurusan ?? 'Pengembangan Perangkat Lunak dan Gim'); ?></td>
                    <td><?php echo e($tentang->kontak ?? 'shifaputriagustin2@gmail.com'); ?></td>
                    <td style="max-width:280px;">
                        <?php echo e($tentang->deskripsi ?? 'Saya merupakan siswa jurusan PPLG di SMKN 4 Tasikmalaya yang sedang belajar membuat dan mengembangkan website.'); ?>

                    </td>
                    <td>
                        <a href="<?php echo e(route('tentang.edit')); ?>"
                           class="btn btn-sm"
                           style="background:#1d6fa5; color:#ffffff; font-weight:600; padding:4px 10px; border-radius:5px;">
                            Edit
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/tentang.blade.php ENDPATH**/ ?>