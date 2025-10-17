<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<form class="row g-3">
    <div class="col-auto">
        <select name="filter_bulan" class="form-control">
            <option value="">--Pilih Bulan--</option>
            <option value="01">Januari</option>
            <option value="02">Februari</option>
            <option value="03">Maret</option>
            <option value="04">April</option>
            <option value="05">Mei</option>
            <option value="06">Juni</option>
            <option value="07">Juli</option>
            <option value="08">Agustus</option>
            <option value="09">September</option>
            <option value="10">Oktober</option>
            <option value="11">November</option>
            <option value="12">Desember</option>
        </select>
    </div>

    <div class="col-auto">
        <select name="filter_tahun" class="form-control">
            <option value="">--Pilih Tahun--</option>
            <option value="2025">2025</option>
            <option value="2026">2026</option>
            <option value="2027">2027</option>
        </select>
    </div>

    <div class="col-auto">
        <select name="filter_user" class="form-control">
            <option value="">--Pilih User--</option>
            <!-- add option value per user in database -->
            <?php foreach ($user as $u): ?> <!-- Find the correct used one-->
                <option value="<?= esc($u['nama']); ?>" <?= ($selected_user && $selected_user['nama'] == $u['nama']) ? 'selected' : '' ?>>
                    <?= esc($u['nama']); ?> <!-- ? -->
                </option>
            <?php endforeach ?>
        </select>
    </div>

    <div class="col-auto">
        <button type="submit" class="btn btn-primary mb-3">Tampilkan</button>
    </div>
    <div class="col-auto">
        <button type="submit" name="export" class="btn btn-success mb-3">Export Excel</button>
    </div>
</form>

<span>Menampilkan Data:
    <!-- also check date and user should be inputted -->
    <?php if ($bulan) : ?>
        <?= date('F Y', strtotime($tahun . '-' . $bulan)) ?>
    <?php else : ?>
        <?= date('F Y') ?>
    <?php endif; ?>
</span>

<table class="table table-striped table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Pegawai</th>
        <th>Tanggal</th>
        <th>Jam Masuk</th>
        <th>Jam Keluar</th>
        <th>Total Jam Kerja</th>
        <th>Total Keterlambatan</th>
    </tr>

    <?php if ($rekap_user) : ?>

        <?php $no = 1;
        foreach ($rekap_user as $rekap) :
            // if ($filter_user && $rekap['nama'] != $filter_user) continue //new
        ?>
            <?php

            //work hour count

            $timestamp_jam_masuk = strtotime($rekap['tanggal_masuk'] . $rekap['jam_masuk']);
            $timestamp_jam_keluar = strtotime($rekap['tanggal_keluar'] . $rekap['jam_keluar']);
            $selisih = $timestamp_jam_keluar - $timestamp_jam_masuk;
            $jam = floor($selisih / 3600);
            $selisih -= $jam * 3600; //$selisih = $selisih - $jam
            $menit = floor($selisih / 60);

            //late hour count

            $jam_masuk_realtime = strtotime($rekap['jam_masuk']);
            $jam_masuk_kantor = strtotime($rekap['jam_masuk_kantor']);
            $selisih_terlambat = $jam_masuk_realtime - $jam_masuk_kantor;
            $jam_terlambat = floor($selisih_terlambat / 3600);
            $selisih_terlambat -= $jam_terlambat * 3600; //$selisih = $selisih - $jam
            $menit_terlambat = floor($selisih_terlambat / 60);

            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $rekap['nama'] ?></td>
                <td><?= date('d F Y', strtotime($rekap['tanggal_masuk'])); ?></td>
                <td><?= $rekap['jam_masuk']; ?></td>
                <td><?= $rekap['jam_keluar']; ?></td>

                <td>
                    <?php if ($rekap['jam_keluar'] == '00:00:00') : ?>
                        0 Jam 0 Menit
                    <?php else : ?>
                        <?= $jam . ' Jam ' . $menit . ' Menit '; ?>
                    <?php endif; ?>

                <td>
                    <?php if ($jam_terlambat <= 0 || $menit_terlambat < 0) : ?>
                        <span class="text-success">On Time</span>
                    <?php else : ?>
                        <?= $jam_terlambat . ' Jam ' . $menit_terlambat . ' Menit '; ?>
                    <?php endif; ?>
                </td>

                </td>
            </tr>

        <?php endforeach; ?>

    <?php else : ?>
        <tr>
            <td colspan="7">Data tidak tersedia</td>
        </tr>
    <?php endif; ?>

</table>

<?= $this->endSection() ?>