<?= $this->extend('pejabat/layout.php') ?>

<?= $this->section('content') ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js" integrity="sha512-dQIiHSl2hr3NWKKLycPndtpbh5iaHLo6MwrXm7F0FM5e+kL2U16oE9uIwPHUl6fQBeCthiEuV/rzP3MiAB8Vfw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<input type="hidden" id="id_pegawai" name="id_pegawai" value="<?= $id_pegawai ?>">
<input type="hidden" id="tanggal_masuk" name="tanggal_masuk" value="<?= $tanggal_masuk ?>">
<input type="hidden" id="tanggal_keluar" name="tanggal_keluar" value="<?= $tanggal_keluar ?>">
<input type="hidden" id="jam_masuk" name="jam_masuk" value="<?= $jam_masuk ?>">
<input type="hidden" id="jam_keluar" name="jam_keluar" value="<?= $jam_keluar ?>">

<div id="my_camera"></div>
<div style="display: none" id="my_result"></div>
<button class="btn btn-primary mt-2" id="ambil_info" type="submit">Submit</button>

<script>
    // ======================WEBCAM stuffs================
    Webcam.set({
        width: 320,
        height: 240,
        dest_width: 320,
        dest_height: 240,
        image_format: 'jpeg',
        jpeg_quality: 90,
        force_flash: false
    });

    Webcam.attach('#my_camera');

    document.getElementById('ambil_info').addEventListener('click',
        function() {
            alert('js jalan');
            let id = document.getElementById('id_pegawai').value;

            let tanggal_masuk = document.getElementById('tanggal_masuk').value;
            let jam_masuk = document.getElementById('jam_masuk').value;

            let tanggal_keluar = document.getElementById('tanggal_masuk').value; //this?
            let jam_keluar = document.getElementById('jam_masuk').value;

            Webcam.snap(function(data_uri) {
                var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function() {
                    document.getElementById('my_result').innerHTML = '<img src="' + data_uri + '"/>';
                    if (xhttp.readyState == 4 && xhttp.status == 200) {
                        window.location.href = '<?= base_url('pejabat/home') ?>';
                    }
                };
                //keluar changed to masuk
                xhttp.open("POST", "<?= base_url('pejabat/presensi_combine_aksi') ?>", true);
                xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhttp.send(
                    'foto_masuk=' + encodeURIComponent(data_uri) +
                    'foto_keluar=' + encodeURIComponent(data_uri) +
                    '&id_pegawai=' + id +
                    '&tanggal_masuk=' + tanggal_masuk +
                    '&tanggal_keluar=' + tanggal_masuk +
                    '&jam_masuk=' + jam_masuk +
                    '&jam_keluar=' + jam_masuk
                );
            })

        });
</script>

<?= $this->endSection() ?>