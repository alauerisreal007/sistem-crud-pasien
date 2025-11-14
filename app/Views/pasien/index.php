<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2 class="mb-3">Data Pasien</h2>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="mb-3">
        <a href="<?= base_url('/pasien/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pasien
        </a>
    </div>

    <form method="get" class="row g-3 mb-3">
        <!-- Provinsi -->
        <div class="col-md-3">
            <label>Provinsi</label>
            <select name="provinsi" id="provinsi" class="form-select">
                <option value="">-- Pilih Provinsi --</option>
                <?php foreach ($provinsi as $p) : ?>
                    <option value="<?= $p['id'] ?>" 
                        <?= ($selectedProvinsi == $p['id']) ? 'selected' : '' ?>>
                        <?= $p['nama_provinsi'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Kota -->
        <div class="col-md-3">
            <label>Kota</label>
            <select name="kota" id="kota" class="form-select">
                <option value="">-- Pilih Kota --</option>
            </select>
        </div>

        <!-- Kecamatan -->
        <div class="col-md-3">
            <label>Kecamatan</label>
            <select name="kecamatan" id="kecamatan" class="form-select">
                <option value="">-- Pilih Kecamatan --</option>
            </select>
        </div>

        <!-- Kelurahan -->
        <div class="col-md-3">
            <label>Kelurahan</label>
            <select name="kelurahan" id="kelurahan" class="form-select">
                <option value="">-- Pilih Kelurahan --</option>
            </select>
        </div>

        <div class="col-12">
            <button class="btn btn-primary">Filter</button>
            <a href="<?= base_url('pasien') ?>" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Pasien</th>
                        <th>Alamat</th>
                        <th>Provinsi</th>
                        <th>Kota</th>
                        <th>Kecamatan</th>
                        <th>Kelurahan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pasiens)) : ?>
                        <?php $no = 1; foreach ($pasiens as $pasien) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($pasien['nama']) ?></td>
                                <td><?= esc($pasien['alamat']) ?></td>
                                <td><?= esc($pasien['nama_provinsi']) ?></td>
                                <td><?= esc($pasien['nama_kota']) ?></td>
                                <td><?= esc($pasien['nama_kecamatan']) ?></td>
                                <td><?= esc($pasien['nama_kelurahan']) ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= base_url('pasien/edit/' . $pasien['id']) ?>" class="btn btn-warning btn-sm ">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="<?= base_url('pasien/delete/' . $pasien['id']) ?>"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data pasien.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
        </table>
    </div>
</div>

<script>

    function loadKota(selected = "") {
        let provId = document.getElementById('provinsi').value;

        if (!provId) {
            document.getElementById('kota').innerHTML = '<option value="">-- Pilih Kota --</option>';
            return;
        }

        fetch('/api/kota/' + provId)
            .then(res => res.json())
            .then(data => {
                let kotaSelect = document.getElementById('kota');
                kotaSelect.innerHTML = '<option value="">-- Pilih Kota --</option>';

                data.forEach(item => {
                    kotaSelect.innerHTML += `
                        <option value="${item.id}" ${selected == item.id ? "selected" : ""}>
                            ${item.nama_kota ?? item.nama}
                        </option>`;
                });
            });
    }

    function loadKecamatan(selected = "") {
        let kotaId = document.getElementById('kota').value;

        if (!kotaId) {
            document.getElementById('kecamatan').innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            return;
        }

        fetch('/api/kecamatan/' + kotaId)
            .then(res => res.json())
            .then(data => {
                let kecSelect = document.getElementById('kecamatan');
                kecSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

                data.forEach(item => {
                    kecSelect.innerHTML += `
                        <option value="${item.id}" ${selected == item.id ? "selected" : ""}>
                            ${item.nama_kecamatan ?? item.nama}
                        </option>`;
                });
            });
    }

    function loadKelurahan(selected = "") {
        let kecId = document.getElementById('kecamatan').value;

        if (!kecId) {
            document.getElementById('kelurahan').innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
            return;
        }

        fetch('/api/kelurahan/' + kecId)
            .then(res => res.json())
            .then(data => {
                let kelSelect = document.getElementById('kelurahan');
                kelSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';

                data.forEach(item => {
                    kelSelect.innerHTML += `
                        <option value="${item.id}" ${selected == item.id ? "selected" : ""}>
                            ${item.nama_kelurahan ?? item.nama}
                        </option>`;
                });
            });
    }

    document.getElementById('provinsi').addEventListener('change', function() {
        loadKota();
        document.getElementById('kecamatan').innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
        document.getElementById('kelurahan').innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
    });

    document.getElementById('kota').addEventListener('change', function() {
        loadKecamatan();
        document.getElementById('kelurahan').innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
    });

    document.getElementById('kecamatan').addEventListener('change', function() {
        loadKelurahan();
    });

    window.onload = function() {

        let selectedProvinsi   = "<?= $selectedProvinsi ?>";
        let selectedKota       = "<?= $selectedKota ?>";
        let selectedKecamatan  = "<?= $selectedKecamatan ?>";
        let selectedKelurahan  = "<?= $selectedKelurahan ?>";

        if (selectedProvinsi) {

            // Load Kota
            loadKota(selectedKota);

            // Tambah delay biar datanya sudah masuk
            setTimeout(() => {

                if (selectedKota) {
                    loadKecamatan(selectedKecamatan);
                }

                setTimeout(() => {
                    if (selectedKecamatan) {
                        loadKelurahan(selectedKelurahan);
                    }
                }, 250);

            }, 250);
        }
    };
</script>

<?= $this->endSection() ?>
