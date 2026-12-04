

<?php $__env->startSection('title', 'Data Guru - PPLG SMKN 4 Tasikmalaya'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .guru-section {
        background-color: #82c8df;
        min-height: calc(100vh - 70px);
        padding: 40px 60px 60px;
    }

    .guru-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .guru-header {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 28px;
    }

    .guru-header-icon {
        width: 68px;
        height: 68px;
        border: 4px solid #046899;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #046899;
        font-size: 36px;
        flex-shrink: 0;
    }

    .guru-header-text h2 {
        color: #046899;
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 2px;
    }

    .guru-header-text p {
        color: #046899;
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }

    .guru-table-wrapper {
        background-color: #ffffff;
        border-radius: 10px 10px 0 0;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    }

    .guru-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .guru-table thead {
        background-color: #046899;
        color: #ffffff;
    }

    .guru-table thead th {
        padding: 16px 24px;
        font-size: 18px;
        font-weight: 700;
        border-right: 1.5px solid #024a6e;
    }

    .guru-table thead th:first-child {
        width: 90px;
        text-align: center;
    }

    .guru-table thead th:nth-child(2) {
        text-align: left;
        padding-left: 50px;
    }

    .guru-table thead th:last-child {
        border-right: none;
        text-align: center;
        width: 40%;
    }

    .guru-table tbody td {
        padding: 14px 24px;
        font-size: 17px;
        font-weight: 600;
        color: #0f172a;
        border-bottom: 1.5px solid #475569;
        border-right: 1.5px solid #475569;
    }

    .guru-table tbody td:first-child {
        text-align: center;
        font-weight: 700;
    }

    .guru-table tbody td:nth-child(2) {
        padding-left: 36px;
    }

    .guru-table tbody td:last-child {
        border-right: none;
        text-align: center;
    }

    .guru-table tbody tr:hover {
        background-color: #f0f9ff;
    }

    @media (max-width: 768px) {
        .guru-section {
            padding: 25px 16px 40px;
        }

        .guru-table thead th:nth-child(2),
        .guru-table tbody td:nth-child(2) {
            padding-left: 16px;
        }

        .guru-table thead th,
        .guru-table tbody td {
            font-size: 14px;
            padding: 12px;
        }
    }
</style>

<div class="guru-section">
    <div class="guru-container">

        <div class="guru-header">
            <div class="guru-header-icon">
                <i class="bi bi-person"></i>
            </div>
            <div class="guru-header-text">
                <h2>Data Guru</h2>
                <p>Daftar guru pengajar di jurusan PPLG</p>
            </div>
        </div>

        <div class="guru-table-wrapper">
            <table class="guru-table">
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
                        <td>Andi Moh Permadi, S.Kom.</td>
                        <td>KK (Konsentrasi Keahlian)</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Bintang Anugrahing Widhi, S.T.</td>
                        <td>KK (Konsentrasi Keahlian)</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Deni Maulana, S.T.</td>
                        <td>KK (Konsentrasi Keahlian)</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Imas Masruroh, S.T.</td>
                        <td>Mata Pelajaran Pilihan (Gim)</td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Suminar, S.Kom., M.Kom.</td>
                        <td>KK (Konsentrasi Keahlian)</td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>Adi Lasan, S.T.</td>
                        <td>KK (Konsentrasi Keahlian)</td>
                    </tr>
                    <tr>
                        <td>7</td>
                        <td>Lisye Diana Inggriani, S.Kom.</td>
                        <td>Mata Pelajaran Pilihan (Android)</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-shifa-laravel13\resources\views/pages/data-guru.blade.php ENDPATH**/ ?>