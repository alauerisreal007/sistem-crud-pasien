<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2><?= esc($title) ?></h2>

<form action="<?= base_url('/pasien/store') ?>" method="post">
    <div class="mb-3">
        <label>Nama Pasien</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required></textarea>
    </div>

    <!-- PROVINSI -->
    <div class="mb-3">
        <label>Provinsi</label>
        <select name="id_provinsi" id="provinsi" class="form-select" required>
            <option value="">-- Pilih Provinsi --</option>
            <?php foreach ($provinsi as $p): ?>
                <option value="<?= $p['id'] ?>"><?= esc($p['nama_provinsi']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- KOTA -->
    <div class="mb-3">
        <label>Kota</label>
        <select name="id_kota" id="kota" class="form-select" required>
            <option value="">-- Pilih Kota --</option>
        </select>
    </div>

    <!-- KECAMATAN -->
    <div class="mb-3">
        <label>Kecamatan</label>
        <select name="id_kecamatan" id="kecamatan" class="form-select" required>
            <option value="">-- Pilih Kecamatan --</option>
        </select>
    </div>

    <!-- KELURAHAN -->
    <div class="mb-3">
        <label>Kelurahan</label>
        <select name="id_kelurahan" id="kelurahan" class="form-select" required>
            <option value="">-- Pilih Kelurahan --</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // ketika provinsi berubah
    $('#provinsi').on('change', function() {
        let id_provinsi = $(this).val();
        $.ajax({
            url: "<?= base_url('api/kota/') ?>/" + id_provinsi,
            method: "GET",
            success: function(data) {
                $('#kota').html('<option value="">-- Pilih Kota --</option>');
                $.each(data, function(i, kota) {
                    $('#kota').append('<option value="'+ kota.id +'">'+ kota.nama_kota +'</option>');
                });
                $('#kecamatan').html('<option value="">-- Pilih Kecamatan --</option>');
                $('#kelurahan').html('<option value="">-- Pilih Kelurahan --</option>');
            }
        });
    });

    // ketika kota berubah
    $('#kota').on('change', function() {
        let id_kota = $(this).val();
        $.ajax({
            url: "<?= base_url('api/kecamatan/') ?>/" + id_kota,
            method: "GET",
            success: function(data) {
                $('#kecamatan').html('<option value="">-- Pilih Kecamatan --</option>');
                $.each(data, function(i, kec) {
                    $('#kecamatan').append('<option value="'+ kec.id +'">'+ kec.nama_kecamatan +'</option>');
                });
                $('#kelurahan').html('<option value="">-- Pilih Kelurahan --</option>');
            }
        });
    });

    // ketika kecamatan berubah
    $('#kecamatan').on('change', function() {
        let id_kecamatan = $(this).val();
        $.ajax({
            url: "<?= base_url('api/kelurahan/') ?>/" + id_kecamatan,
            method: "GET",
            success: function(data) {
                $('#kelurahan').html('<option value="">-- Pilih Kelurahan --</option>');
                $.each(data, function(i, kel) {
                    $('#kelurahan').append('<option value="'+ kel.id +'">'+ kel.nama_kelurahan +'</option>');
                });
            }
        });
    });
});
</script>

<?= $this->endSection() ?>
