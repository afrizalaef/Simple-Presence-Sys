<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<?php date_default_timezone_set('Asia/Jakarta'); ?>
<span>Data tanggal <?= date('d F Y') ?></span>

<div class="row">
    <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
            <div class="icon purple">
                <i class="lni lni-users"></i>
            </div>
            <div class="content">
                <h6 class="mb-10">Total Pegawai</h6>
                <h3 class="text-bold mb-10"><?= $total_employees; ?></h3>
            </div>
        </div>
        <!-- End Icon Cart -->
    </div>
    <!-- End Col -->
    <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
            <div class="icon success">
                <i class="lni lni-checkmark-circle"></i>
            </div>
            <div class="content">
                <h6 class="mb-10">Kehadiran</h6>
                <h3 class="text-bold mb-10"><?= $total_attendance; ?></h3>
            </div>
        </div>
        <!-- End Icon Cart -->
    </div>
    <!-- End Col -->
    <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
            <div class="icon primary">
                <i class="lni lni-cross-circle"></i>
            </div>
            <div class="content">
                <h6 class="mb-10">Alpha</h6>
                <h3 class="text-bold mb-10"><?= $total_employees - $total_absence; ?></h3>
            </div>
        </div>
        <!-- End Icon Cart -->
    </div>
    <!-- End Col -->
    <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
            <div class="icon orange">
                <i class="lni lni-information"></i>
            </div>
            <div class="content">
                <h6 class="mb-10">Cuti/Izin/Sakit</h6>
                <h3 class="text-bold mb-10"><?= $total_absence; ?></h3>
            </div>
        </div>
        <!-- End Icon Cart -->
    </div>
    <!-- End Col -->
</div>

<?= $this->endSection() ?>