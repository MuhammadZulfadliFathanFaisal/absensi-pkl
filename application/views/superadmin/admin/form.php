<h2><?= isset($admin) ? 'Edit Admin' : 'Tambah Admin' ?></h2>
<form method="post">
    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= isset($admin) ? $admin->nama : '' ?>" required><br>
    <label>Username</label><br>
    <input type="text" name="username" value="<?= isset($admin) ? $admin->username : '' ?>" required><br>
    <label>Password <?= isset($admin) ? '(Kosongkan jika tidak diubah)' : '' ?></label><br>
    <input type="password" name="password"><br><br>
    <button type="submit">Simpan</button>
</form>
