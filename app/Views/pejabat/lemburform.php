<?= $this->extend('pejabat/layout.php') ?>

<?= $this->section('content') ?>

<table class="table table-striped" id="datatables">
    <thead>
        <tr>
            <th>No</th>
            <th>Id pegawai</th>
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
                    <td><?= $abs['id_pegawai']; ?></td>
                    <td><?= $abs['keterangan']; ?></td>
                    <td><?= $abs['tanggal']; ?></td>
                    <td><?= $abs['deskripsi']; ?></td>
                    <td>
                        <a class="badge bg-primary" href="<?= base_url('file_ketidakhadiran/' . $abs['file']) ?>">Download</a> <!-- HERE on 'file' -->
                    </td>
                    <td>
                        <?php if ($abs['status_pengajuan'] == 'Pending') : ?>
                            <span class="text-warning"><?= $abs['status_pengajuan']; ?></span>
                        <?php else : ?>
                            <span class="text-success"><?= $abs['status_pengajuan']; ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="badge bg-success" href="<?= base_url('pejabat/approval_ketidakhadiran/' . $abs['id']) ?>">Approve</a>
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