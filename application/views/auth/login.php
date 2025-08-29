<?php $this->load->view('partials/header', ['title' => 'Login']); ?>

<script src="https://website-widgets.pages.dev/dist/sienna.min.js" defer></script>

<div class="form-container">
    <h2 class="text-center">Login Pengguna</h2>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php elseif ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <form action="<?= base_url('index.php/auth/login') ?>" method="post" id="loginForm">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" required placeholder="email@example.com">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <input type="password" name="password" id="password" class="form-control" required placeholder="Minimal 6 karakter">
        </div>

        <button type="submit" class="btn btn-primary w-100">Masuk</button>

        <div class="mt-3 text-center">
            <a href="<?= base_url('index.php/auth/register') ?>" class="btn btn-link">Belum punya akun? Daftar</a>
        </div>
    </form>
</div>

<?php $this->load->view('partials/footer'); ?>
