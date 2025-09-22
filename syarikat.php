<?php include 'menu.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Tambah Syarikat Baharu</h2>

  <form action="maklumat.php" method="post">
    <label>Nama Syarikat</label>
    <input type="text" name="nama_syarikat" required>

    <label>Nama Pegawai</label>
    <input type="text" name="nama_pegawai" required>

    <label>Gred</label>
    <input type="text" name="gred" required>

    <label>Kategori B</label>
    <input type="text" name="kategori_b" required>

    <label>Kategori CE</label>
    <input type="text" name="kategori_ce" required>

    <label>Alamat</label>
    <input type="text" name="alamat" required>

    <label>No. Telefon</label>
    <input type="text" name="no_tel" required>

    <label>Emel</label>
    <input type="text" name="emel" required>

    <label>Tarikh Daftar</label>
    <input type="text" name="tarikh_daftar" required>

    <label>Tempoh Sah Laku</label>
    <input type="text" name="tempoh_sah" required>

    <label>Pautan Dokumen</label>
    <input type="text" name="pautan_doc" required>

    <input type="submit" value="Hantar">
  </form>
</div>

