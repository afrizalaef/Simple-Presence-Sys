<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<a href="<?= base_url('admin/info_presensi/create'); ?>" class="btn btn-primary"><i class="lni lni-circle-plus"></i> Tambah Data</a>

<table class="table table-striped" id="datatables">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Lokasi</th>
            <th>Alamat Lokasi</th>
            <th>Tipe Lokasi</th>
            <!-- <th>Latitude</th>
            <th>Longitude</th>
            <th>Radius</th>
            <th>Zona Waktu</th>
            <th>Jam Masuk</th>
            <th>Jam Pulang</th> -->
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1;
        foreach ($info_presensi as $inpres) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $inpres['nama_lokasi']; ?></td>
                <td><?= $inpres['alamat_lokasi']; ?></td>
                <td><?= $inpres['tipe_lokasi']; ?></td>
                <td>
                    <a href="<?= base_url('admin/info_presensi/detail/' . $inpres['id']); ?>" class="badge bg-primary">Detail</a>
                    <a href="<?= base_url('admin/info_presensi/edit/' . $inpres['id']); ?>" class="badge bg-warning">Ubah</a>
                    <a href="<?= base_url('admin/info_presensi/delete/' . $inpres['id']); ?>" class="badge bg-danger tombol-hapus">Hapus</a>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>