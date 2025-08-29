<?php $this->load->view('partials/header'); ?>
<div class="container mt-5">
    <h3>Absensi Keluar</h3>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
    <?php elseif($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('index.php/absensi/simpan_keluar') ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="foto">Upload Foto Keluar</label>
            <input type="file" name="foto" class="form-control" required accept="image/*">
        </div>
        <button type="submit" class="btn btn-warning">Absen Keluar</button>
    </form><br>
</div>
        <div class="mb-3 text-center">
            <a href="<?= base_url('index.php/user/dashboard') ?>" class="btn btn-warning absen-btn">Kembali</a>
        </div>
<?php $this->load->view('partials/footer'); ?>