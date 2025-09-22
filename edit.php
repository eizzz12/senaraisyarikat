<?php
include 'menu.php';
include 'sambungan.php';

$id = $_GET['id'] ?? 0;

// tarik maklumat syarikat
$sql = "SELECT * FROM syarikat WHERE id = $id";
$result = $sambungan->query($sql);
$row = $result->fetch_assoc();

// kalau form dihantar (update maklumat)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_syarikat     = $_POST['nama_syarikat'];
    $nama_pegawai      = $_POST['nama_pegawai'];
    $gred              = $_POST['gred'];
    $kategori_b        = $_POST['kategori_b'];
    $kategori_ce       = $_POST['kategori_ce'];
    $alamat_berdaftar  = $_POST['alamat_berdaftar'];
    $alamat_surat      = $_POST['alamat_surat'];
    $telefon_pejabat   = $_POST['telefon_pejabat'];
    $telefon_peribadi_1 = $_POST['telefon_peribadi_1'];
    $telefon_peribadi_2 = $_POST['telefon_peribadi_2'];
    $lesen_cidb        = $_POST['lesen_cidb'];
    $lesen_ppk         = $_POST['lesen_ppk'];
    $lesen_spkk        = $_POST['lesen_spkk'];
    $lesen_stb         = $_POST['lesen_stb'];
    $lesen_ssm         = $_POST['lesen_ssm'];
    $tempoh_lesen_ssm  = $_POST['tempoh_lesen_ssm'];
    $nama_bank         = $_POST['nama_bank'];
    $no_akaun_bank     = $_POST['no_akaun_bank'];
    $salinan_bank      = $_POST['salinan_bank'];

    $sql_update = "UPDATE syarikat SET
        nama_syarikat    = '$nama_syarikat',
        nama_pegawai     = '$nama_pegawai',
        gred             = '$gred',
        kategori_b       = '$kategori_b',
        kategori_ce      = '$kategori_ce',
        alamat_berdaftar = '$alamat_berdaftar',
        alamat_surat     = '$alamat_surat',
        telefon_pejabat  = '$telefon_pejabat',
        telefon_peribadi_1 = '$telefon_peribadi_1',
        telefon_peribadi_2 = '$telefon_peribadi_2',
        lesen_cidb       = '$lesen_cidb',
        lesen_ppk        = '$lesen_ppk',
        lesen_spkk       = '$lesen_spkk',
        lesen_stb        = '$lesen_stb',
        lesen_ssm        = '$lesen_ssm',
        tempoh_lesen_ssm = '$tempoh_lesen_ssm',
        nama_bank        = '$nama_bank',
        no_akaun_bank    = '$no_akaun_bank',
        salinan_bank     = '$salinan_bank'
        WHERE id = $id";

    if ($sambungan->query($sql_update)) {
        echo "<script>alert('Maklumat berjaya dikemaskini!'); window.location='senarai.php';</script>";
    } else {
        echo "Ralat: " . $sambungan->error;
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Kemaskini Maklumat Syarikat</h2>

  <form method="post">
    <label>Nama Syarikat</label>
    <input type="text" name="nama_syarikat" value="<?= $row['nama_syarikat'] ?? '' ?>" required>

    <label>Nama Pegawai</label>
    <input type="text" name="nama_pegawai" value="<?= $row['nama_pegawai'] ?? '' ?>">

    <label>Gred</label>
    <input type="text" name="gred" value="<?= $row['gred'] ?? '' ?>">

    <label>Kategori B</label>
    <input type="text" name="kategori_b" value="<?= $row['kategori_b'] ?? '' ?>">

    <label>Kategori CE</label>
    <input type="text" name="kategori_ce" value="<?= $row['kategori_ce'] ?? '' ?>">

    <label>Alamat Berdaftar</label>
    <textarea name="alamat_berdaftar"><?= $row['alamat_berdaftar'] ?? '' ?></textarea>

    <label>Alamat Surat</label>
    <textarea name="alamat_surat"><?= $row['alamat_surat'] ?? '' ?></textarea>

    <label>Telefon Pejabat</label>
    <input type="text" name="telefon_pejabat" value="<?= $row['telefon_pejabat'] ?? '' ?>">

    <label>Telefon Peribadi 1</label>
    <input type="text" name="telefon_peibadi_1" value="<?= $row['telefon1'] ?? '' ?>">

    <label>Telefon Peribadi 2</label>
    <input type="text" name="telefon_peribadi_2" value="<?= $row['telefon2'] ?? '' ?>">

    <label>Tempoh Lesen CIDB</label>
    <input type="text" name="lesen_cidb" value="<?= $row['lesen_cidb'] ?? '' ?>">

    <label>Lesen PPK (Link)</label>
    <input type="text" name="lesen_ppk" value="<?= $row['lesen_ppk'] ?? '' ?>">

    <label>Lesen SPKK (Link)</label>
    <input type="text" name="lesen_spkk" value="<?= $row['lesen_spkk'] ?? '' ?>">

    <label>Lesen STB (Link)</label>
    <input type="text" name="lesen_stb" value="<?= $row['lesen_stb'] ?? '' ?>">

    <label>Tempoh Lesen SSM</label>
    <input type="text" name="tempoh_lesen_ssm" value="<?= $row['tempoh_lesen_ssm'] ?? '' ?>">

    <label>Lesen SSM (Link)</label>
    <input type="text" name="lesen_ssm" value="<?= $row['lesen_ssm'] ?? '' ?>">

    <label>Nama Bank</label>
    <input type="text" name="nama_bank" value="<?= $row['nama_bank'] ?? '' ?>">

    <label>No Akaun Bank</label>
    <input type="text" name="no_akaun_bank" value="<?= $row['no_akaun_bank'] ?? '' ?>">

    <label>Salinan Bank (Link)</label>
    <input type="text" name="salinan_bank" value="<?= $row['salinan_bank'] ?? '' ?>">

    <div style="margin-top:20px;">
      <button type="submit" class="button">Simpan</button>
      <a href="senarai.php" class="button">Batal</a>
    </div>
  </form>
</div>