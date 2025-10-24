<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<div class="card col-md-6">
    <div class="card-body">
        <form method="POST" action="<?= base_url('admin/data_pegawai/update/' . $pegawai['id']) ?>" enctype="multipart/form-data">

            <?php csrf_field() ?>

            <div class="input-style-1">
                <label>Nama</label>
                <input type="text" class="form-control <?= ($validation->hasError('nama')) ? 'is-invalid' : '' ?>" name="nama" placeholder="Nama" value="<?= $pegawai['nama']; ?>" />
                <div class="invalid-feedback"><?= $validation->getError('nama') ?></div>
            </div>

            <div class="input-style-1">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" value="<?= $pegawai['jenis_kelamin'] ?>" class="form-control <?= ($validation->hasError('jenis_kelamin')) ? 'is-invalid' : '' ?>">
                    <option value="">--Pilih Jenis Kelamin--</option>
                    <option <?php if ($pegawai['jenis_kelamin'] == 'Pria') {
                                echo 'selected';
                            } ?> value="Pria">Pria</option>
                    <option <?php if ($pegawai['jenis_kelamin'] == 'Wanita') {
                                echo 'selected';
                            } ?> value="Wanita">Wanita</option>
                </select>
                <div class="invalid-feedback"><?= $validation->getError('jenis_kelamin') ?></div>
            </div>

            <div class="input-style-1">
                <label>Jabatan</label>
                <select name="jabatan" class="form-control <?= ($validation->hasError('jabatan')) ? 'is-invalid' : '' ?>">
                    <?php foreach ($jabatan as $jab) : ?>
                        <option value="<?= $jab['id']; ?>"
                            <?= ($pegawai['nama_jabatan'] == $jab['id']) ? 'selected' : '' ?>>
                            <?= $jab['jabatan']; ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <div class="invalid-feedback"><?= $validation->getError('jabatan') ?></div>
            </div>

            <div class="input-style-1">
                <label>Lokasi Presensi</label>
                <select name="info_presensi" class="form-control <?= ($validation->hasError('info_presensi')) ? 'is-invalid' : '' ?>">
                    <?php foreach ($info_presensi as $lok) : ?>
                        <option value="<?= $lok['id']; ?>"
                            <?= ($pegawai['info_presensi'] == $lok['id']) ? 'selected' : '' ?>>
                            <?= $lok['nama_lokasi']; ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <div class="invalid-feedback"><?= $validation->getError('info_presensi') ?></div>
            </div>

            <div class="input-style-1">
                <label>No. Handphone</label>
                <input type="text" class="form-control <?= ($validation->hasError('no_hp')) ? 'is-invalid' : '' ?>" name="no_hp" placeholder="No. Handphone" value="<?= $pegawai['no_hp']; ?>" />
                <div class="invalid-feedback"><?= $validation->getError('no_hp') ?></div>
            </div>

            <div class="input-style-1">
                <label>Foto <span style="color: gray;">*(tidak melebihi 10MB dengan format PNG, JPG, JPEG)</span></label>
                <input type="hidden" value="<?= $pegawai['foto']; ?>" name="foto_lama">
                <input type="file" class="form-control <?= ($validation->hasError('foto')) ? 'is-invalid' : '' ?>" name="foto" />
                <div class="invalid-feedback"><?= $validation->getError('foto') ?></div>
            </div>

            <div class="input-style-1">
                <label>Username</label>
                <input type="text" class="form-control <?= ($validation->hasError('username')) ? 'is-invalid' : '' ?>" name="username" placeholder="Username" value="<?= $pegawai['username']; ?>" />
                <div class="invalid-feedback"><?= $validation->getError('username') ?></div>
            </div>

            <div class="input-style-1">
                <label>Password</label>
                <input type="hidden" value="<?= $pegawai['password']; ?>" name="password_old">
                <input type="password" class="form-control <?= ($validation->hasError('password')) ? 'is-invalid' : '' ?>" name="password" placeholder="Kosongkan Jika Tidak Ingin Mengganti Password" />
                <div class="invalid-feedback"><?= $validation->getError('password') ?></div>
            </div>

            <div class="input-style-1">
                <label>Konfirmasi Password</label>
                <input type="password" class="form-control <?= ($validation->hasError('cpassword')) ? 'is-invalid' : '' ?>" name="cpassword" placeholder="Konfirmasi Password Baru" />
                <div class="invalid-feedback"><?= $validation->getError('cpassword') ?></div>
            </div>

            <div class="input-style-1"> <!-- Make the value current value-->
                <label>Role</label>
                <select name="role" class="form-control <?= ($validation->hasError('role')) ? 'is-invalid' : '' ?>" disabled>
                    <?php foreach ($role as $rol) : ?>
                        <option value="<?= $rol['id']; ?>"
                            <?= ($pegawai['user_role'] == $rol['id']) ? 'selected' : ''; ?>>
                            <?= $rol['role']; ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <div class="invalid-feedback"><?= $validation->getError('role') ?></div>
            </div>

            <div class="input-style-1">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control <?= ($validation->hasError('alamat')) ? 'is-invalid' : '' ?>" cols="30" rows="5" placeholder="Alamat"><?= $pegawai['alamat']; ?></textarea>
                <div class="invalid-feedback"><?= $validation->getError('alamat') ?></div>
            </div>

            <div class="input-style-1"> <!-- Status new-->
                <label>Status</label>
                <input type="hidden" name="status" cols="30" rows="5" value=<?= $pegawai['status']; ?>></input>
            </div>

            <div class="input-style-1">
                <label>Kerja Di Weekend? (Sabtu/Minggu)</label>
                <input type="checkbox" name="weekend_allowed" cols="30" rows="5" value=<?= $pegawai['weekend_allowed']; ?>></input>
            </div>

            <button type="submit" class="btn btn-primary">Ubah</button>

        </form>
    </div>
</div>

<?= $this->endSection() ?>