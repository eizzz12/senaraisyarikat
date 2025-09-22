<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'pendaftaran2025';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM syarikat WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Syarikat tidak dijumpai.";
    exit;
}

$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>MAKLUMAT PENUH SYARIKAT</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f8ff;
        }

        h2 {
            background-color: #e6c200 ;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }

        .wrapper {
            padding: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border: 1px solid #ccc;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            text-align: left;
            padding: 15px;
            vertical-align: top;
        }

        th {
            width: 25%;
            background-color: #ffe819ff;
            color: #000000ff;
        }

        tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        a {
            color: #000000ff;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>MAKLUMAT PENUH SYARIKAT</h2>
    <div class="wrapper">
        <table>
            <tr><th>Email</th><td><?= htmlspecialchars($data['email'] ?? '-') ?></td></tr>
            <tr><th>Nama Syarikat</th><td><?= htmlspecialchars($data['nama_syarikat'] ?? '-') ?></td></tr>
            <tr><th>Tempoh Lesen CIDB</th><td><?= htmlspecialchars($data['tempoh_lesen_cidb'] ?? '-') ?></td></tr>
            <tr>
              <th>Lesen PPK</th>
              <td>
                <?php if (!empty($data['lesen_ppk'])): ?>
                  <a href="<?= htmlspecialchars($data['lesen_ppk']) ?>" target="_blank">Lihat Dokumen</a>
                <?php else: ?>Tiada pautan.<?php endif; ?>
              </td>
            </tr>
            <tr>
              <th>Lesen SPKK</th>
              <td>
                <?php if (!empty($data['lesen_spkk'])): ?>
                  <a href="<?= htmlspecialchars($data['lesen_spkk']) ?>" target="_blank">Lihat Dokumen</a>
                <?php else: ?>Tiada pautan.<?php endif; ?>
              </td>
            </tr>
            <tr>
              <th>Lesen STB</th>
              <td>
                <?php if (!empty($data['lesen_stb'])): ?>
                  <a href="<?= htmlspecialchars($data['lesen_stb']) ?>" target="_blank">Lihat Dokumen</a>
                <?php else: ?>Tiada pautan.<?php endif; ?>
              </td>
            </tr>
            <tr><th>Gred</th><td><?= htmlspecialchars($data['gred'] ?? '-') ?></td></tr>
            <tr><th>Kategori B</th><td><?= htmlspecialchars($data['kategori_b'] ?? '-') ?></td></tr>
            <tr><th>Kategori CE</th><td><?= htmlspecialchars($data['kategori_ce'] ?? '-') ?></td></tr>
            <tr><th>Tempoh Lesen SSM</th><td><?= htmlspecialchars($data['tempoh_lesen_ssm'] ?? '-') ?></td></tr>
            <tr>
              <th>Lesen SSM</th>
              <td>
                <?php if (!empty($data['lesen_ssm'])): ?>
                  <a href="<?= htmlspecialchars($data['lesen_ssm']) ?>" target="_blank">Lihat Dokumen</a>
                <?php else: ?>Tiada pautan.<?php endif; ?>
              </td>
            </tr>
            <tr><th>Nama Pegawai</th><td><?= htmlspecialchars($data['nama_pegawai'] ?? '-') ?></td></tr>
            <tr><th>Telefon Pejabat</th><td><?= htmlspecialchars($data['telefon_pejabat'] ?? '-') ?></td></tr>
            <tr><th>Telefon Peribadi 1</th><td><?= htmlspecialchars($data['telefon_peribadi_1'] ?? '-') ?></td></tr>
            <tr><th>Telefon Peribadi 2</th><td><?= htmlspecialchars($data['telefon_peribadi_2'] ?? '-') ?></td></tr>
            <tr><th>Alamat Berdaftar</th><td><?= htmlspecialchars($data['alamat_berdaftar'] ?? '-') ?></td></tr>
            <tr><th>Alamat Surat</th><td><?= htmlspecialchars($data['alamat_surat'] ?? '-') ?></td></tr>
            <tr><th>Nama Bank</th><td><?= htmlspecialchars($data['nama_bank'] ?? '-') ?></td></tr>
            <tr><th>No Akaun Bank</th><td><?= htmlspecialchars($data['no_akaun_bank'] ?? '-') ?></td></tr>
            <tr>
              <th>Salinan Bank</th>
              <td>
                <?php if (!empty($data['pautan_salinan_bank'])): ?>
                  <a href="<?= htmlspecialchars($data['pautan_salinan_bank']) ?>" target="_blank">Lihat Dokumen</a>
                <?php else: ?>Tiada pautan.<?php endif; ?>
              </td>
            </tr>
        </table>
    </div>
</body>
</html>
