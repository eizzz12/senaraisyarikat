<?php
$pelayan = "localhost";
$user = "root";
$kata_laluan = "";
$nama_db = "pendaftaran2025";

$sambungan = new mysqli($pelayan, $user, $kata_laluan, $nama_db);

if ($sambungan->connect_error) {
  die("Sambungan gagal: " . $sambungan->connect_error);
}
?>


