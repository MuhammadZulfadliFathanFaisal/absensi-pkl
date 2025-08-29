<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <script src="https://website-widgets.pages.dev/dist/sienna.min.js" defer></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-custom {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .absen-btn {
            width: 100%;
        }
    </style>
</head>
<body>
<?php $this->load->view('partials/header', ['title' => 'Dashboard']); ?>

<div class="container mt-4 mb-5">
    <div class="card card-custom p-4">
        <h4 class="mb-3 text-center">Selamat datang, <strong><?= $this->session->userdata('nama') ?></strong></h4>

        <p class="text-center mb-4">
            Instansi: <strong><?= $this->session->userdata('instansi') ?></strong><br>
            Divisi: <strong><?= $this->session->userdata('divisi') ?></strong>
        </p>

        <div class="row mb-4">
            <div class="col-md-6 mb-2">
                <a href="<?= base_url('index.php/absensi/form_masuk') ?>" class="btn btn-success absen-btn">Absensi Masuk</a>
            </div>
            <div class="col-md-6 mb-2">
                <a href="<?= base_url('index.php/absensi/form_keluar') ?>" class="btn btn-warning absen-btn">Absensi Keluar</a>
            </div>
        </div>

        <hr>
        <div class="text-center mt-4">
            <a href="<?= base_url('index.php/auth/logout') ?>" class="btn btn-danger">Logout</a>
        </div>
    </div>
</div>

<?php $this->load->view('partials/footer'); ?>
</body>
</html>
