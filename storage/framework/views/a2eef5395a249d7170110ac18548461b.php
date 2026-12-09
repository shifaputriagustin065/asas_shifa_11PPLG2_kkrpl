

<?php $__env->startSection('title', 'Edit Tentang / Profil Pembuat'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1d6fa5;">Edit Tentang / Profil Pembuat</h2>
            <p class="text-muted small mb-0">Perbarui informasi profil pembuat yang tampil di halaman depan.</p>
        </div>
        <a href="<?php echo e(route('tentang')); ?>" class="btn btn-outline-primary">Kembali</a>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="<?php echo e(route('tentang.update')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Pembuat</label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           class="form-control"
                           value="<?php echo e(old('nama', $tentang->nama ?? $tentang->nama_pembuat ?? 'Shifa Putri')); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label for="kelas" class="form-label fw-semibold">Kelas</label>
                    <input type="text"
                           id="kelas"
                           name="kelas"
                           class="form-control"
                           value="<?php echo e(old('kelas', $tentang->kelas ?? 'XI PPLG 2')); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label for="jurusan" class="form-label fw-semibold">Jurusan</label>
                    <input type="text"
                           id="jurusan"
                           name="jurusan"
                           class="form-control"
                           value="<?php echo e(old('jurusan', $tentang->jurusan ?? 'Pengembangan Perangkat Lunak dan Gim (PPLG)')); ?>">
                </div>

                <div class="mb-3">
                    <label for="kontak" class="form-label fw-semibold">Kontak / Email</label>
                    <input type="text"
                           id="kontak"
                           name="kontak"
                           class="form-control"
                           value="<?php echo e(old('kontak', $tentang->kontak ?? 'Shifaputriagustin2@gmail.com')); ?>">
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Singkat</label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              rows="4"
                              class="form-control"><?php echo e(old('deskripsi', $tentang->deskripsi ?? 'Saya merupakan siswa jurusan PPLG yang sedang belajar membuat dan mengembangkan website.')); ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="foto" class="form-label fw-semibold">Foto Profil (Opsional)</label>
                    <input type="file"
                           id="foto"
                           name="foto"
                           class="form-control"
                           accept="image/*">
                    <?php if(!empty($tentang->foto_pembuat ?? null)): ?>
                        <div class="mt-2">
                            <img src="<?php echo e(asset('storage/' . $tentang->foto_pembuat)); ?>"
                                 alt="Foto saat ini"
                                 class="rounded-2 border"
                                 style="height: 90px; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?php echo e(route('tentang')); ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #1d6fa5;">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/tentang-edit.blade.php ENDPATH**/ ?>