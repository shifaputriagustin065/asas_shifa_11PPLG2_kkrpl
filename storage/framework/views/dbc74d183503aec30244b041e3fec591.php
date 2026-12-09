

<?php $__env->startSection('title', 'Sunting Guru'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-4">

    <div class="mx-auto rounded-3 shadow-sm overflow-hidden" style="max-width: 720px; background: #ffffff; border: 1px solid #bfdbfe;">

        <div class="py-3 px-4 text-center" style="background: #1d6fa5; color: #ffffff;">
            <h4 class="fw-bold mb-0">
                GURU EDIT DATA
            </h4>
        </div>

        <div class="p-4">
            <?php if($errors->any()): ?>
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php
                $guruId = $guru->id_guru ?? $guru->id ?? null;
                $selectedMapel = old('id_mapel', $guru->id_mapel ?? '');
            ?>

            <form action="<?php echo e(route('guru.update', $guruId)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #1e3a8a;">NIP</label>
                    <input type="text" name="nip" class="form-control" style="border-color: #93c5fd;"
                           value="<?php echo e(old('nip', $guru->nip ?? '')); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #1e3a8a;">Nama Guru</label>
                    <input type="text" name="nama_guru" class="form-control" style="border-color: #93c5fd;"
                           value="<?php echo e(old('nama_guru', $guru->nama_guru ?? $guru->nama ?? '')); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #1e3a8a;">Foto Guru</label>
                    <?php if(!empty($guru->foto)): ?>
                        <div class="mb-2">
                            <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>"
                                 alt="<?php echo e($guru->nama_guru ?? 'Guru'); ?>"
                                 style="width:64px; height:64px; object-fit:cover; border-radius:8px; border:2px solid #93c5fd;">
                        </div>
                    <?php else: ?>
                        <div class="mb-1 small" style="color: #475569;">Belum ada foto guru.</div>
                    <?php endif; ?>
                    <input type="file" name="foto" class="form-control" style="border-color: #93c5fd;"
                           accept=".jpg,.jpeg,.png">
                    <small class="text-muted">Format JPG, JPEG, atau PNG. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #1e3a8a;">Nomor HP</label>
                    <input type="text" name="no_hp" class="form-control" style="border-color: #93c5fd;"
                           value="<?php echo e(old('no_hp', $guru->no_hp ?? '')); ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold" style="color: #1e3a8a;">Mata Pelajaran</label>
                    <select name="id_mapel" class="form-select" style="border-color: #93c5fd;" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        <?php $__currentLoopData = $mapels ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mapel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $mapelValue = $mapel->id_mapel ?? $mapel->id;
                                $mapelLabel = $mapel->nama_mapel ?? $mapel->nama ?? 'Mata Pelajaran';
                            ?>
                            <option value="<?php echo e($mapelValue); ?>" <?php echo e($selectedMapel == $mapelValue ? 'selected' : ''); ?>>
                                <?php echo e($mapelLabel); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="<?php echo e(route('data-guru')); ?>" class="btn px-4 py-2"
                       style="background: #6b7280; color: #ffffff; font-weight: 600; border-radius: 6px;">
                        Kembali
                    </a>
                    <button type="submit" class="btn px-4 py-2"
                            style="background: #1d6fa5; color: #ffffff; font-weight: 600; border-radius: 6px;">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/guru_edit.blade.php ENDPATH**/ ?>