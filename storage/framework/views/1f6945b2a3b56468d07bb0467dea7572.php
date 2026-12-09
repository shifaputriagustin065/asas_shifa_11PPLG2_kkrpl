

<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-4">

    <div class="text-center mb-4">
        <h2 class="fw-bold mb-1" style="color:#1d6fa5;">
            DATA GURU
        </h2>
        <p class="mb-0" style="font-size:14px; color:#2563eb;">
            Informasi data guru dan mata pelajaran
        </p>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success mb-3">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-end mb-3">
        <a href="<?php echo e(route('guru.create')); ?>"
           class="btn btn-sm px-3 py-2"
           style="background:#1d6fa5; color:#ffffff; font-weight:600; border-radius:6px;">
            + Tambah Guru
        </a>
    </div>

    <div class="table-responsive rounded-3 shadow-sm" style="border:1px solid #bfdbfe;">
        <table class="table align-middle mb-0" style="background:#ffffff; color:#1e3a8a;">
            <thead style="background:#1d6fa5; color:#ffffff;">
                <tr>
                    <th style="width:55px;">No</th>
                    <th style="width:85px;">Foto</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                    <th>No. HP</th>
                    <th style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $gurus ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $guruId = $guru->id_guru ?? $guru->id ?? null;
                        $namaGuru = $guru->nama_guru ?? $guru->nama ?? 'Guru';
                        $namaMapel = $guru->nama_mapel ?? $guru->mapel ?? '-';
                    ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td>
                            <?php if(!empty($guru->foto)): ?>
                                <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>"
                                     alt="<?php echo e($namaGuru); ?>"
                                     style="width:42px; height:42px; object-fit:cover; border-radius:50%; border:2px solid #93c5fd;">
                            <?php else: ?>
                                <div style="width:42px; height:42px; background:#dbeafe; color:#1d6fa5; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700;">
                                    <?php echo e(strtoupper(substr($namaGuru, 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($guru->nip ?? '-'); ?></td>
                        <td class="fw-semibold"><?php echo e($namaGuru); ?></td>
                        <td><?php echo e($namaMapel); ?></td>
                        <td><?php echo e($guru->no_hp ?? '-'); ?></td>
                        <td>
                            <?php if(!is_null($guruId)): ?>
                                <a href="<?php echo e(route('guru.edit', $guruId)); ?>"
                                   class="btn btn-sm"
                                   style="background:#3b82f6; color:#ffffff; font-weight:600; padding:3px 8px; border-radius:5px;">
                                    Edit
                                </a>
                                <form action="<?php echo e(route('guru.destroy', $guruId)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="btn btn-sm"
                                            style="background:#1e40af; color:#ffffff; font-weight:600; padding:3px 8px; border-radius:5px;"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4" style="color:#1e3a8a;">
                            Belum ada data guru.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/data-guru.blade.php ENDPATH**/ ?>