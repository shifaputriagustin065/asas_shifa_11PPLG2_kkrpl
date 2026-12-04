

<?php $__env->startSection('content'); ?>

<div class="container mt-5">

    <h2>Data Guru</h2>
    <p>Daftar Guru SMKN 4 Tasikmalaya</p>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Mata Pelajaran</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Nama Guru 1</td>
                <td>PPLG</td>
            </tr>

            <tr>
                <td>2</td>
                <td>Nama Guru 2</td>
                <td>PPLG</td>
            </tr>
        </tbody>

    </table>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/guru.blade.php ENDPATH**/ ?>