<?php $this->load->view('partials/header', ['title' => 'Kelola Instansi & Divisi']); ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kelola Instansi & Divisi</h3>
        <a href="<?= base_url('index.php/superadmin'); ?>" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    <!-- Tambah Instansi + Divisi -->
    <div class="card shadow-sm p-3 mb-4">
        <h5 class="mb-3">Tambah Instansi Baru</h5>
        <form action="<?= base_url('index.php/superadmin/tambah_instansi'); ?>" method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Instansi</label>
                <input type="text" name="nama_instansi" class="form-control" placeholder="Nama Instansi" required>
            </div>

            <div class="col-12"><hr><strong>Divisi (opsional)</strong></div>

            <div id="divisi-wrapper">
                <div class="row g-2 divisi-row mb-2">
                    <div class="col-md-4">
                        <input type="text" name="divisi_nama[]" class="form-control" placeholder="Nama Divisi">
                    </div>
                    <div class="col-md-3">
                        <input type="time" name="divisi_jm[]" class="form-control" placeholder="Jam Masuk Terlambat">
                    </div>
                    <div class="col-md-3">
                        <input type="time" name="divisi_jp[]" class="form-control" placeholder="Jam Pulang Awal">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="button" class="btn btn-outline-danger btn-remove">Hapus</button>
                    </div>
                </div>
            </div>

            <div class="col-md-12 d-flex gap-2">
                <button type="button" id="btnAddDivisi" class="btn btn-outline-primary">+ Tambah Baris Divisi</button>
                <button type="submit" class="btn btn-success">Simpan Instansi</button>
            </div>
        </form>
    </div>

    <!-- Daftar Instansi & Divisi -->
    <div class="card shadow-sm p-3">
        <h5>Daftar Instansi</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 260px;">Instansi</th>
                        <th>Divisi</th>
                        <th style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($instansi_list)): ?>
                        <tr><td colspan="3" class="text-center">Belum ada instansi</td></tr>
                    <?php else: ?>
                        <?php
                        // kelompokkan divisi by id_instansi
                        $grouped = [];
                        foreach ($divisi_all as $d) {
                            $grouped[$d->id_instansi][] = $d;
                        }
                        ?>
                        <?php foreach ($instansi_list as $ins): ?>
                            <tr>
                                <td>
                                    <form action="<?= base_url('index.php/superadmin/update_instansi/'.$ins->id); ?>" method="post" class="d-flex gap-2">
                                        <input type="text" name="nama_instansi" class="form-control" value="<?= htmlspecialchars($ins->nama_instansi) ?>" required>
                                        <button type="submit" class="btn btn-warning btn-sm">Simpan</button>
                                    </form>
                                </td>
                                <td>
                                    <?php
                                      $divs = isset($grouped[$ins->id]) ? $grouped[$ins->id] : [];
                                    ?>
                                    <?php if (empty($divs)): ?>
                                        <em class="text-muted">Belum ada divisi</em>
                                    <?php else: ?>
                                        <ul class="mb-2">
                                            <?php foreach ($divs as $dv): ?>
                                                <li class="mb-1">
                                                    <strong><?= htmlspecialchars($dv->nama_divisi); ?></strong>
                                                    <?php if ($dv->jam_masuk_terlambat): ?>
                                                        <span class="badge bg-secondary">Terlambat ≥ <?= htmlspecialchars($dv->jam_masuk_terlambat); ?></span>
                                                    <?php endif; ?>
                                                    <?php if ($dv->jam_pulang_awal): ?>
                                                        <span class="badge bg-secondary">Pulang ≤ <?= htmlspecialchars($dv->jam_pulang_awal); ?></span>
                                                    <?php endif; ?>
                                                    <a href="<?= base_url('index.php/superadmin/hapus_divisi/'.$dv->id); ?>" class="btn btn-outline-danger btn-sm ms-2" onclick="return confirm('Hapus divisi ini?')">Hapus</a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <!-- Tambah divisi untuk instansi ini -->
                                    <form action="<?= base_url('index.php/superadmin/tambah_divisi/'.$ins->id); ?>" method="post" class="row g-2">
                                        <div class="col-md-4">
                                            <input type="text" name="nama_divisi" class="form-control" placeholder="Nama Divisi" required>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="time" name="jam_masuk_terlambat" class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="time" name="jam_pulang_awal" class="form-control">
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
                                        </div>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('index.php/superadmin/hapus_instansi/'.$ins->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus instansi ini beserta seluruh divisinya?')">Hapus Instansi</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php $this->load->view('partials/footer'); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.getElementById('divisi-wrapper');
    const btnAdd  = document.getElementById('btnAddDivisi');

    btnAdd.addEventListener('click', function() {
        const row = document.createElement('div');
        row.className = 'row g-2 divisi-row mb-2';
        row.innerHTML = `
            <div class="col-md-4">
                <input type="text" name="divisi_nama[]" class="form-control" placeholder="Nama Divisi">
            </div>
            <div class="col-md-3">
                <input type="time" name="divisi_jm[]" class="form-control" placeholder="Jam Masuk Terlambat">
            </div>
            <div class="col-md-3">
                <input type="time" name="divisi_jp[]" class="form-control" placeholder="Jam Pulang Awal">
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-outline-danger btn-remove">Hapus</button>
            </div>
        `;
        wrapper.appendChild(row);
    });

    wrapper.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('btn-remove')) {
            const row = e.target.closest('.divisi-row');
            if (row) row.remove();
        }
    });
});
</script>
