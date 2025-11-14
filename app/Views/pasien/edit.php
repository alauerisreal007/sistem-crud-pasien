<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Edit Pasien</h2>

    <form action="<?= base_url('pasien/update/' . $pasien['id']) ?>" method="post">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Pasien</label>
            <input type="text" name="nama" id="nama" class="form-control"
                   value="<?= esc($pasien['nama']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                   value="<?= esc($pasien['tanggal_lahir']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="Laki-laki" <?= ($pasien['jenis_kelamin'] == "Laki-laki" ? 'selected' : '') ?>>Laki-laki</option>
                <option value="Perempuan" <?= ($pasien['jenis_kelamin'] == "Perempuan" ? 'selected' : '') ?>>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control" required><?= esc($pasien['alamat']) ?></textarea>
        </div>

        <!-- PROVINSI -->
        <div class="mb-3">
            <label class="form-label">Provinsi</label>
            <select name="id_provinsi" class="form-control" required>
                <option value="">-- Pilih Provinsi --</option>
                <?php foreach ($provinsis as $p): ?>
                    <option value="<?= $p['id'] ?>" 
                            <?= $pasien['id_provinsi'] == $p['id'] ? 'selected' : '' ?>>
                        <?= $p['nama_provinsi'] ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <!-- KOTA -->
        <div class="mb-3">
            <label class="form-label">Kota</label>
            <select name="id_kota" class="form-control" required>
                <option value="">-- Pilih Kota --</option>
                <?php foreach ($kotas as $k): ?>
                    <option value="<?= $k['id'] ?>" 
                            <?= $pasien['id_kota'] == $k['id'] ? 'selected' : '' ?>>
                        <?= $k['nama_kota'] ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <!-- KECAMATAN -->
        <div class="mb-3">
            <label class="form-label">Kecamatan</label>
            <select name="id_kecamatan" class="form-control" required>
                <option value="">-- Pilih Kecamatan --</option>
                <?php foreach ($kecamatans as $kec): ?>
                    <option value="<?= $kec['id'] ?>"
                            <?= $pasien['id_kecamatan'] == $kec['id'] ? 'selected' : '' ?>>
                        <?= $kec['nama_kecamatan'] ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <!-- KELURAHAN -->
        <div class="mb-3">
            <label class="form-label">Kelurahan</label>
            <select name="id_kelurahan" class="form-control" required>
                <option value="">-- Pilih Kelurahan --</option>
                <?php foreach ($kelurahans as $kel): ?>
                    <option value="<?= $kel['id'] ?>"
                            <?= $pasien['id_kelurahan'] == $kel['id'] ? 'selected' : '' ?>>
                        <?= $kel['nama_kelurahan'] ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="<?= base_url('/pasien') ?>" class="btn btn-secondary">Kembali</a>

    </form>
</div>

<?= $this->endSection() ?>
