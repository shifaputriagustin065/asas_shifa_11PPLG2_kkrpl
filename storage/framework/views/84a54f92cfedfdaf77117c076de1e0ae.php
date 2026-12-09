

<?php $__env->startSection('title', 'Tambah Guru'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-4">

    <div class="mx-auto p-4 rounded-3 shadow-sm" style="max-width: 720px; background: #ffffff; border: 1px solid #bfdbfe;">

        <h2 class="fw-bold text-center mb-4" style="color: #1d6fa5;">
            TAMBAH DATA GURU
        </h2>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('guru.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">NIP</label>
                <input type="text" name="nip" class="form-control" style="border-color: #93c5fd;"
                       value="<?php echo e(old('nip')); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Nama Guru</label>
                <input type="text" name="nama_guru" class="form-control" style="border-color: #93c5fd;"
                       value="<?php echo e(old('nama_guru')); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Mata Pelajaran</label>
                <select name="id_mapel" class="form-select" style="border-color: #93c5fd;" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    <?php $__currentLoopData = $mapels ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mapel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $mapelValue = $mapel->id_mapel ?? $mapel->id;
                            $mapelLabel = $mapel->nama_mapel ?? $mapel->nama ?? 'Mata Pelajaran';
                        ?>
                        <option value="<?php echo e($mapelValue); ?>" <?php echo e(old('id_mapel') == $mapelValue ? 'selected' : ''); ?>>
                            <?php echo e($mapelLabel); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Nomor HP</label>
                <input type="text" name="no_hp" class="form-control" style="border-color: #93c5fd;"
                       value="<?php echo e(old('no_hp')); ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Foto Guru</label>
                <input type="file" name="foto" class="form-control" style="border-color: #93c5fd;"
                       accept=".jpg,.jpeg,.png">
                <small class="text-muted">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</small>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="<?php echo e(route('data-guru')); ?>" class="btn px-4 py-2"
                   style="background: #6b7280; color: #ffffff; font-weight: 600; border-radius: 6px;">
                    Kembali
                </a>
                <button type="submit" class="btn px-4 py-2"
                        style="background: #1d6fa5; color: #ffffff; font-weight: 600; border-radius: 6px;">
                    Simpan Guru
                </button>
            </div>
        </form>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/guru_create.blade.php ENDPATH**/ ?>