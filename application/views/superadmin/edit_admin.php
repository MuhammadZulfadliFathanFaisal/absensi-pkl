<script src="https://website-widgets.pages.dev/dist/sienna.min.js" defer></script>
<?php $this->load->view('partials/header', ['title' => 'Edit Admin']); ?>

<div class="container mt-4">

    <!-- Tombol Kembali -->
    <div class="mb-3">
        <a href="<?= base_url('index.php/superadmin') ?>" class="btn btn-secondary btn-sm">&larr; Kembali ke Dashboard</a>
    </div>

    <h3 class="mb-4 text-center">✏️ Edit Data Admin</h3>

    <div class="card shadow-sm p-4 mx-auto" style="max-width: 600px;">
        <form action="<?= base_url('superadmin/update_admin/' . $admin->id) ?>" method="post">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Admin</label>
                <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($admin->nama) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Admin</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($admin->email) ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Isi jika ingin ganti password" minlength="6">
            </div>
            <div class="mb-3">
                <label for="divisi" class="form-label">Divisi</label>
                <select name="divisi" id="divisi" class="form-control" required>
                    <option value="" disabled>Pilih Divisi</option>
                    <?php foreach($divisi_list as $d): ?>
                        <option value="<?= $d->nama_divisi ?>" <?= ($admin->divisi == $d->nama_divisi) ? 'selected' : '' ?>>
                            <?= $d->nama_divisi ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="<?= base_url('superadmin') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>

</div>

<?php $this->load->view('partials/footer'); ?>
