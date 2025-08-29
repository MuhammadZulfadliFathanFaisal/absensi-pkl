<h2>Kelola Admin</h2>
<a href="<?= site_url('superadmin/add_admin') ?>">Tambah Admin</a>
<table border="1" cellpadding="5">
    <tr>
        <th>Nama</th>
        <th>Username</th>
        <th>Aksi</th>
    </tr>
    <?php foreach($admins as $a): ?>
    <tr>
        <td><?= $a->nama ?></td>
        <td><?= $a->username ?></td>
        <td>
            <a href="<?= site_url('superadmin/edit_admin/'.$a->id) ?>">Edit</a> |
            <a href="<?= site_url('superadmin/delete_admin/'.$a->id) ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
