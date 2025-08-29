<h2>Data Absensi</h2>

<form method="get">
    <label>Divisi</label>
    <select name="divisi">
        <option value="">Semua</option>
        <?php foreach($divisi as $d): ?>
            <option value="<?= $d->id ?>" <?= ($this->input->get('divisi') == $d->id) ? 'selected' : '' ?>><?= $d->nama_divisi ?></option>
        <?php endforeach; ?>
    </select>
    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= $this->input->get('tanggal') ?>">
    <button type="submit">Filter</button>
</form>

<table border="1" cellpadding="5">
    <tr>
        <th>Nama</th>
        <th>Divisi</th>
        <th>Tanggal</th>
        <th>Waktu</th>
        <th>Foto</th>
    </tr>
    <?php foreach($absensi as $a): ?>
    <tr>
        <td><?= $a->nama ?></td>
        <td><?= $a->divisi ?></td>
        <td><?= $a->tanggal ?></td>
        <td><?= $a->waktu ?></td>
        <td><img src="<?= base_url('application/uploads/absensi/'.$a->foto) ?>" width="80"></td>
    </tr>
    <?php endforeach; ?>
</table>
            