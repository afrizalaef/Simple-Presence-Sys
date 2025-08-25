<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<div class="card col-md-6">
    <div class="card-body">
        <form method="POST" action="<?= base_url('admin/role/update/' . $role['id']) ?>">

            <?php csrf_field() ?>

            <div class="input-style-1">
                <label>Nama Role</label>
                <input type="text" class="form-control <?= ($validation->hasError('role')) ? 'is-invalid' : '' ?>" name="role" placeholder="Nama role" value="<?= $role['role']; ?>" />
                <div class="invalid-feedback"><?= $validation->getError('role') ?></div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>

        </form>
    </div>
</div>

<?= $this->endSection() ?>