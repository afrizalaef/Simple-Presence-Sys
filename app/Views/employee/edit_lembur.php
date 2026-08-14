<?= $this->extend('employee/layout.php') ?>

<?= $this->section('content') ?>

<div class="card col-md-6">
    <div class="card-body">
        <form method="POST" action="<?= base_url('employee/overtime/update/' . $lembur['id']) ?>" enctype="multipart/form-data">

            <?php csrf_field() ?>

            <div class="input-style-1">
                <label>Keterangan</label>
                <select name="keterangan" value="" class="form-control <?= ($validation->hasError('keterangan')) ? 'is-invalid' : '' ?>">
                    <option value="<?= $lembur['keterangan'] ?>"><?= $lembur['keterangan'] ?></option>
                    <option value="Lembur Weekdays">Lembur Weekdays</option>
                    <option value="Lembur Weekend">Lembur Weekend</option>
                </select>
                <div class="invalid-feedback"><?= $validation->getError('keterangan') ?></div>
            </div>

            <div class="input-style-1">
                <label>Tanggal Ajuan Lembur</label>
                <input type="date" class="form-control <?= ($validation->hasError('tanggal')) ? 'is-invalid' : '' ?>" name="tanggal" value="<?= $ketidakhadiran['tanggal'] ?>" />
                <div class="invalid-feedback"><?= $validation->getError('tanggal') ?></div>
            </div>

            <div class="input-style-1">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control <?= ($validation->hasError('deskripsi')) ? 'is-invalid' : '' ?>" cols="30" rows="5" placeholder="Deskripsi"><?= set_value('deskripsi'); ?><?= $ketidakhadiran['deskripsi']; ?></textarea>
                <div class="invalid-feedback"><?= $validation->getError('deskripsi') ?></div>
            </div>

            <div class="input-style-1">
                <label>File</label>
                <input type="hidden" name="file_lama" value="<?= $ketidakhadiran['file'] ?>">
                <input type="file" class="form-control <?= ($validation->hasError('file')) ? 'is-invalid' : '' ?>" name="file" value="<?= set_value('file'); ?>" />
                <div class="invalid-feedback"><?= $validation->getError('file') ?></div>
            </div>

            <button type="submit" class="btn btn-primary">Ubah</button>

        </form>
    </div>
</div>

<?= $this->endSection() ?>