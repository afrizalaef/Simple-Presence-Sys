<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<div class="card col-md-6">
    <div class="card-body">
        <form method="POST" action="<?= base_url('admin/atur_presensi/store') ?>">

            <?php csrf_field() ?>

            <div class="input-style-1">
                <label>Tanggal Libur</label>
                <input type="date" class="form-control <?= ($validation->hasError('date')) ? 'is-invalid' : '' ?>" name="date" placeholder="Tanggal Libur" value="<?= set_value('date'); ?>" />
                <div class="invalid-feedback"><?= $validation->getError('date') ?></div>
            </div>

            <div class="input-style-1">
                <label>Keterangan Libur</label>
                <textarea name="name" class="form-control <?= ($validation->hasError('name')) ? 'is-invalid' : '' ?>" cols="30" rows="5" placeholder="Keterangan Libur"><?= set_value('name'); ?></textarea>
                <div class="invalid-feedback"><?= $validation->getError('name') ?></div>
            </div>

            <div class="input-style-1">
                <label>Libur Nasional</label>
                <input type="checkbox" name="is_national" placeholder="Tipe Lokasi" value="1" <?= set_value('is_national') ? 'checked' : '' ?> />
                <div class="invalid-feedback"><?= $validation->getError('is_national') ?></div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>

        </form>
    </div>
</div>

<?= $this->endSection() ?>