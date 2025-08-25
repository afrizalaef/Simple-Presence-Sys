<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<a href="<?= base_url('admin/role/create'); ?>" class="btn btn-primary"><i class="lni lni-circle-plus"></i>Tambah Data</a>

<table class="table table-striped" id="datatables">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Role</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1;
        foreach ($role as $rol) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $rol['role']; ?></td>
                <td>
                    <a href="<?= base_url('admin/role/edit/' . $rol['id']); ?>" class="badge bg-primary">Ubah</a>
                    <a href="<?= base_url('admin/role/delete/' . $rol['id']); ?>" class="badge bg-danger tombol-hapus">Hapus</a>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>