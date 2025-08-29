<script src="https://website-widgets.pages.dev/dist/sienna.min.js" defer></script>
<?php $this->load->view('partials/header', ['title' => 'Dashboard Superadmin']); ?>

<div class="container mt-4">

    <div class="d-flex justify-content-end mb-3">
        <a href="<?= site_url('auth/logout'); ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin logout?')">
            Logout
        </a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0 text-center">Manajemen Admin & Data Absensi</h3>
        <a href="<?= base_url('index.php/superadmin/kelola_instansi'); ?>" class="btn btn-outline-primary btn-sm">
            Kelola Instansi & Divisi
        </a>
    </div>

    <!-- Form Tambah Admin Baru -->
<div class="card shadow-sm p-3 mb-4">
    <h5>Tambah Admin Baru</h5>
    <form action="<?= base_url('index.php/superadmin/tambah_admin') ?>" method="post" class="row g-3">
        <div class="col-md-3">
            <input type="text" class="form-control" name="nama" placeholder="Nama Admin" required>
        </div>
        <div class="col-md-3">
            <input type="email" class="form-control" name="email" placeholder="Email Admin" required>
        </div>
        <div class="col-md-3">
            <input type="password" class="form-control" name="password" placeholder="Password (min 6 karakter)" minlength="6" required>
        </div>

        <!-- Pilih Instansi -->
        <div class="col-md-3">
            <select name="instansi_id" id="instansi_id" class="form-control" required>
                <option value="" disabled selected>Pilih Instansi</option>
                <?php if (!empty($instansi_list)): ?>
                    <?php foreach($instansi_list as $ins): ?>
                        <option value="<?= (int)$ins->id ?>"><?= htmlspecialchars($ins->nama_instansi) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Pilih Divisi (dinamis sesuai instansi) -->
        <div class="col-md-3">
            <select name="divisi" id="divisi_select" class="form-control" required>
                <option value="" disabled selected>Pilih Divisi</option>
            </select>
        </div>

        <div class="col-md-12 d-flex align-items-end">
            <button type="submit" class="btn btn-primary">Tambah Admin</button>
        </div>
    </form>
</div>

    <!-- Daftar Admin -->
    <div class="card shadow-sm p-3 mb-4">
        <h5>Daftar Admin</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Divisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($admin_list)): ?>
                        <tr><td colspan="5">Belum ada admin</td></tr>
                    <?php else: ?>
                        <?php $no=1; foreach($admin_list as $admin): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($admin->nama) ?></td>
                            <td><?= htmlspecialchars($admin->email) ?></td>
                            <td><?= htmlspecialchars($admin->divisi) ?></td>
                            <td>
                                <a href="<?= base_url('superadmin/edit_admin/' . $admin->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="<?= base_url('superadmin/hapus_admin/' . $admin->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus admin ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Data Absensi -->
    <div class="card shadow-sm p-3">
        <h5>Data Absensi</h5>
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
                    <?php if(!empty($absensi_list)): ?>
                        <?php $no = 1; foreach($absensi_list as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row->nama); ?></td>
                                <td><?= htmlspecialchars($row->instansi) ?></td>
                                <td><?= htmlspecialchars($row->divisi) ?></td>
                                <td><?= date('d-m-Y', strtotime($row->tanggal)) ?></td>
                                <td><?= htmlspecialchars($row->jam_masuk ?? '-') ?></td>
                                <td><?= htmlspecialchars($row->jam_keluar ?? '-') ?></td>
                                <td>
                                    <?php if(!empty($row->foto_masuk)): ?>
                                        <img src="<?= base_url('uploads/absensi/' . $row->foto_masuk); ?>" width="70">
                                    <?php else: ?>- <?php endif; ?>
                                </td>
                                <td>
                                    <?php if(!empty($row->foto_keluar)): ?>
                                        <img src="<?= base_url('uploads/absensi/' . $row->foto_keluar); ?>" width="70">
                                    <?php else: ?>- <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center">Belum ada data absensi</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php $this->load->view('partials/footer'); ?>

<!-- AJAX: Ambil Divisi by Instansi -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const instansiSelect = document.getElementById('instansi_id');
    const divisiSelect   = document.getElementById('divisi_select');

    function resetDivisi() {
        divisiSelect.innerHTML = '<option value="" disabled selected>Pilih Divisi</option>';
    }

    if (instansiSelect) {
        instansiSelect.addEventListener('change', function() {
            const id = this.value;
            resetDivisi();
            if (!id) return;

            fetch('<?= base_url('index.php/superadmin/get_divisi_by_instansi_ajax/'); ?>' + id)
                .then(r => r.json())
                .then(list => {
                    if (!Array.isArray(list) || list.length === 0) {
                        resetDivisi();
                        return;
                    }
                    list.forEach(d => {
                        const opt = document.createElement('option');
                        // simpan NAMA divisi ke users.divisi (sesuai skema sekarang)
                        opt.value = d.nama_divisi;
                        opt.textContent = d.nama_divisi;
                        divisiSelect.appendChild(opt);
                    });
                })
                .catch(() => resetDivisi());
        });
    }
});
</script>

