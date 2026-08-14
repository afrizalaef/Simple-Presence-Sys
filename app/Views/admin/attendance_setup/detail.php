<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<a href="<?= base_url('admin/atur_presensi/create'); ?>" class="btn btn-primary"><i class="lni lni-circle-plus"></i>Tambah Data</a>

<table class="table table-striped" id="datatables">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal Libur</th>
            <th>Nama Libur</th>
            <th>Libur Nasional</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1;
        foreach ($holiday as $h_row) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $h_row['date']; ?></td>
                <td><?= $h_row['name']; ?></td>
                <td><?= $h_row['is_national'] ? 'Yes' : 'No' ?></td>
                <td>
                    <a href="<?= base_url('admin/atur_presensi/edit/' . $h_row['id']); ?>" class="badge bg-primary">Ubah</a>
                    <a href="<?= base_url('admin/atur_presensi/delete/' . $h_row['id']); ?>" class="badge bg-danger tombol-hapus">Hapus</a>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>