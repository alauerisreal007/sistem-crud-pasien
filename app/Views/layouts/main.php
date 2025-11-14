<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sistem Data Pasien') ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        header {
            background-color: #0d6efd;
            color: white;
            padding: 1rem;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 0.8rem;
            text-align: center;
            margin-top: 17.5rem;
        }
        .container {
            max-width: 1000px;
        }
    </style>
</head>
<body>

    <header>
        <div class="container d-flex justify-content-between align-items-center">
            <h3 class="m-0">🏥 Sistem Data Pasien</h3>
            <nav>
                <a href="<?= base_url('/pasien') ?>" class="btn btn-light btn-sm">Beranda</a>
            </nav>
        </div>
    </header>

    <main class="container mt-4">
        <?= $this->renderSection('content') ?>
    </main>

    <footer>
        &copy; <?= date('Y') ?> Sistem Data Pasien - Semua Hak Dilindungi
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
