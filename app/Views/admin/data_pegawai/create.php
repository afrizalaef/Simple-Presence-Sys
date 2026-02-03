<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<div class="card col-md-12">
    <div class="card-body">
        <form method="POST" action="<?= base_url('admin/data_pegawai/store') ?>" enctype="multipart/form-data">

            <?php csrf_field() ?>

            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-style-1">
                                <label>NPP <span style="color: red;">*</span></label>
                                <input type="number" class="form-control" name="npp" placeholder="NPP" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-style-1">
                                <label>NKK <span style="color: red;">*</span></label>
                                <input type="number" class="form-control" name="nkk" placeholder="NKK" />
                            </div>
                        </div>
                    </div>

                    <div class="input-style-1">
                        <label>Nama<span style="color: red;">*</span></label>
                        <input type="text" class="form-control <?= ($validation->hasError('nama')) ? 'is-invalid' : '' ?>" name="nama" placeholder="Nama" value="<?= set_value('nama'); ?>" />
                        <div class="invalid-feedback"><?= $validation->getError('nama') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>Jenis Kelamin<span style="color: red;">*</span></label>
                        <select name="jenis_kelamin" value="" class="form-control <?= ($validation->hasError('jenis_kelamin')) ? 'is-invalid' : '' ?>">
                            <option value="">--Pilih Jenis Kelamin--</option>
                            <option value="Pria">Pria</option>
                            <option value="Wanita">Wanita</option>
                        </select>
                        <div class="invalid-feedback"><?= $validation->getError('jenis_kelamin') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>Jabatan<span style="color: red;">*</span></label>
                        <select name="jabatan" class="form-control <?= ($validation->hasError('jabatan')) ? 'is-invalid' : '' ?>">
                            <option value="">--Pilih Jabatan--</option>
                            <?php foreach ($jabatan as $jab) : ?>
                                <option value="<?= $jab['id']; ?>"><?= $jab['jabatan']; ?></option>
                            <?php endforeach ?>
                        </select>
                        <div class="invalid-feedback"><?= $validation->getError('jabatan') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>Lokasi Presensi<span style="color: red;">*</span></label>
                        <select name="info_presensi" class="form-control <?= ($validation->hasError('info_presensi')) ? 'is-invalid' : '' ?>">
                            <option value="">--Pilih Lokasi Presensi--</option>
                            <?php foreach ($info_presensi as $inpres) : ?>
                                <option value="<?= $inpres['id']; ?>"><?= $inpres['nama_lokasi']; ?></option>
                            <?php endforeach ?>
                        </select>
                        <div class="invalid-feedback"><?= $validation->getError('info_presensi') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>No. Handphone<span style="color: red;">*</span></label>
                        <input type="text" class="form-control <?= ($validation->hasError('no_hp')) ? 'is-invalid' : '' ?>" name="no_hp" placeholder="No. Handphone" value="<?= set_value('no_hp'); ?>" />
                        <div class="invalid-feedback"><?= $validation->getError('no_hp') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>Foto <span style="color: gray;">*(tidak melebihi 10MB dengan format PNG, JPG, JPEG)</span></label>
                        <input type="file" class="form-control <?= ($validation->hasError('foto')) ? 'is-invalid' : '' ?>" name="foto" />
                        <div class="invalid-feedback"><?= $validation->getError('foto') ?></div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="input-style-1">
                        <label>Username<span style="color: red;">*</span></label>
                        <input type="text" class="form-control <?= ($validation->hasError('username')) ? 'is-invalid' : '' ?>" name="username" placeholder="Username" value="<?= set_value('username'); ?>" />
                        <div class="invalid-feedback"><?= $validation->getError('username') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>Password<span style="color: red;">*</span></label>
                        <input type="password" class="form-control <?= ($validation->hasError('password')) ? 'is-invalid' : '' ?>" name="password" placeholder="Password" />
                        <div class="invalid-feedback"><?= $validation->getError('password') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>Konfirmasi Password<span style="color: red;">*</span></label>
                        <input type="password" class="form-control <?= ($validation->hasError('cpassword')) ? 'is-invalid' : '' ?>" name="cpassword" placeholder="Confirm Password" />
                        <div class="invalid-feedback"><?= $validation->getError('cpassword') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>Role<span style="color: red;">*</span></label>
                        <select name="role" class="form-control <?= ($validation->hasError('role')) ? 'is-invalid' : '' ?>">
                            <option value="">--Pilih Role--</option>
                            <?php foreach ($role as $rol) : ?>
                                <option value="<?= $rol['id']; ?>"><?= $rol['role']; ?></option>
                            <?php endforeach ?>
                        </select>
                        <div class="invalid-feedback"><?= $validation->getError('role') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>Alamat<span style="color: red;">*</span></label>
                        <textarea name="alamat" class="form-control <?= ($validation->hasError('alamat')) ? 'is-invalid' : '' ?>" cols="30" rows="5" placeholder="Alamat"><?= set_value('alamat'); ?></textarea>
                        <div class="invalid-feedback"><?= $validation->getError('alamat') ?></div>
                    </div>

                    <div class="input-style-1">
                        <label>Kerja Di Weekend? (Sabtu/Minggu)</label>
                        <input type="checkbox" name="weekend_allowed" cols="30" rows="5" value="1"></input>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>

        </form>
    </div>
</div>

<?= $this->endSection() ?>