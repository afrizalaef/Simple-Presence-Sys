<?= $this->extend('pejabat/layout.php') ?>

<?= $this->section('content') ?>

<a href="<?= base_url('pejabat/ketidakhadiran/create'); ?>" class="btn btn-primary"><i class="lni lni-circle-plus"></i>Ajukan</a>

<table class="table table-striped" id="datatables">
    <thead>
        <tr>
            <th>No</th>
            <th>Keterangan</th>
            <th>Tanggal</th>
            <th>Deskripsi</th>
            <th>File</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <?php if ($ketidakhadiran) : ?>

        <tbody>
            <?php $no = 1;
            foreach ($ketidakhadiran as $abs) : ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $abs['keterangan']; ?></td>
                    <td><?= $abs['tanggal']; ?></td>
                    <td><?= $abs['deskripsi']; ?></td>
                    <td>
                        <a class="badge bg-primary" href="<?= base_url('file_ketidakhadiran/' . $abs['file']) ?>">Download</a> <!-- HERE on 'file' -->
                    </td>
                    <td><?= $abs['status_pengajuan']; ?></td>

                    <td>
                        <a href="<?= base_url('pejabat/ketidakhadiran/edit/' . $abs['id']); ?>" class="badge bg-primary">Edit</a>
                        <a href="<?= base_url('pejabat/ketidakhadiran/delete/' . $abs['id']); ?>" class="badge bg-danger tombol-hapus">Delete</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    <?php else : ?>

        <tbody>
            <tr>
                <td colspan="7">Data masih kosong</td>
            </tr>
        </tbody>

    <?php endif; ?>
</table>

<?= $this->endSection() ?>