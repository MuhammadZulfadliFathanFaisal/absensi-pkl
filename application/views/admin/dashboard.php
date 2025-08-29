<script src="https://website-widgets.pages.dev/dist/sienna.min.js" defer></script>
<?php $this->load->view('partials/header', ['title' => 'Dashboard Admin']); ?>

<div class="container mt-4">

    <!-- Tombol Logout mirip user -->
    <div class="d-flex justify-content-end mb-3">
        <a href="<?= site_url('auth/logout'); ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin logout?')">
            Logout
        </a>
    </div>

    <h3 class="mb-4 text-center">📋 Data Absensi</h3>

    <!-- Filter Form -->
    <form method="get" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="date" name="tanggal" value="<?= $this->input->get('tanggal'); ?>" class="form-control">
        </div>
        <div class="col-md-3">
            <select name="nama" class="form-control">
                <option value="">-- Semua Peserta PKL --</option>
                <?php foreach ($peserta_list as $p): ?>
                    <option value="<?= $p->nama; ?>" <?= ($this->input->get('nama') == $p->nama) ? 'selected' : ''; ?>>
                        <?= $p->nama; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <div class="card shadow-sm p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Instansi</th>
                        <th>Divisi</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Foto Masuk</th>
                        <th>Foto Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($absensi)): ?>
                        <?php $no = 1; foreach ($absensi as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row->nama); ?></td>
                                <td><?= htmlspecialchars($row->instansi); ?></td>
                                <td><?= htmlspecialchars($row->divisi); ?></td>
                                <td><?= htmlspecialchars($row->tanggal); ?></td>

                                <!-- Jam Masuk -->
                                <td>
                                    <?= htmlspecialchars($row->jam_masuk); ?>
                                    <?php if (!empty($jam_masuk_terlambat) && $row->jam_masuk > $jam_masuk_terlambat): ?>
                                        <span class="badge bg-danger">Terlambat</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Jam Keluar -->
                                <td>
                                    <?= htmlspecialchars($row->jam_keluar); ?>
                                    <?php if (!empty($jam_pulang_awal) && $row->jam_keluar < $jam_pulang_awal): ?>
                                        <span class="badge bg-warning text-dark">Pulang Awal</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Foto Masuk -->
                                <td>
                                    <?php if (!empty($row->foto_masuk)): ?>
                                        <img src="<?= base_url('uploads/absensi/' . $row->foto_masuk); ?>" width="70">
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Foto Keluar -->
                                <td>
                                    <?php if (!empty($row->foto_keluar)): ?>
                                        <img src="<?= base_url('uploads/absensi/' . $row->foto_keluar); ?>" width="70">
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data absensi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('partials/footer'); ?>
