<?= $this->extend('employee/layout.php') ?>

<?= $this->section('content') ?>

<a href="<?= base_url('employee/overtime/create'); ?>" class="btn btn-primary"><i class="lni lni-circle-plus"></i>Ajukan</a>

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

    <?php if ($lembur) : ?>

        <tbody>
            <?php $no = 1;
            foreach ($lembur as $lemb) : ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $lemb['keterangan']; ?></td>
                    <td><?= $lemb['tanggal']; ?></td>
                    <td><?= $lemb['deskripsi']; ?></td>
                    <td>
                        <a class="badge bg-primary" href="<?= base_url('file_ketidakhadiran/' . $lemb['file']) ?>">Download</a> <!-- HERE on 'file' -->
                    </td>
                    <td><?= $lemb['status_pengajuan']; ?></td>

                    <td>
                        <a href="<?= base_url('employee/overtime/edit/' . $lemb['id']); ?>" class="badge bg-primary">Edit</a>
                        <a href="<?= base_url('employee/overtime/delete/' . $lemb['id']); ?>" class="badge bg-danger tombol-hapus">Delete</a>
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