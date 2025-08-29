<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Akun</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://website-widgets.pages.dev/dist/sienna.min.js" defer></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-container {
            max-width: 500px;
            margin: 40px auto;
            background-color: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
<?php $this->load->view('partials/header', ['title' => 'Registrasi']); ?>
<div class="container">
    <div class="form-container">
        <h2>Registrasi</h2>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
        <?php elseif($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
        <?php endif; ?>

        <form action="<?= base_url('index.php/auth/save_register') ?>" method="post" id="registerForm">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" name="password" id="password" class="form-control" required minlength="6">
                <div class="form-text">Minimal 6 karakter.</div>
            </div>

            <label>Instansi</label>
<select id="instansi" name="instansi" class="form-control" required>
    <option value="">-- Pilih Instansi --</option>
    <?php if (!empty($instansi)): ?>
        <?php foreach ($instansi as $i): ?>
            <option value="<?= $i->id_instansi ?>"><?= $i->nama_instansi ?></option>
        <?php endforeach; ?>
    <?php else: ?>
        <option value="">Tidak ada instansi</option>
    <?php endif; ?>
</select>

<label>Divisi</label>
<select id="divisi" name="divisi" class="form-control" required>
    <option value="">-- Pilih Divisi --</option>
</select>

            <button type="submit" class="btn btn-primary w-100">Daftar</button>
            <div class="mt-3 text-center" style="margin-bottom: 30px;">
    <a href="<?= base_url('index.php/auth') ?>" class="btn btn-link">← Kembali ke Login</a>
</div>
        </form>
    </div>
</div>

<!-- Validasi JS + AJAX Divisi -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#instansi').change(function() {
    var id_instansi = $(this).val();
    if (id_instansi) {
        $.ajax({
            url: "<?= base_url('index.php/auth/get_divisi_by_instansi') ?>",
            type: "POST", // Ubah dari GET ke POST
            dataType: "json",
            data: { id_instansi: id_instansi }, // Kirim data sebagai objek
            success: function(data) {
                $('#divisi').empty().append('<option value="">-- Pilih Divisi --</option>');
                $.each(data, function(index, item) {
                    $('#divisi').append('<option value="'+ item.id_divisi +'">'+ item.nama_divisi +'</option>');
                });
            },
            error: function() {
                alert('Gagal memuat divisi');
            }
        });
    } else {
        $('#divisi').empty().append('<option value="">-- Pilih Divisi --</option>');
    }
});
</script>
<?php $this->load->view('partials/footer'); ?>
</body>
</html>
