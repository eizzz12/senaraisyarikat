<?php include 'menu.php'; include 'sambungan.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Senarai Syarikat</h2>

  <!-- Carian & Filter -->
  <div style="margin-bottom:15px; display:flex; gap:10px; flex-wrap:wrap;">
    <input type="text" id="carianNama" placeholder="Cari Nama..." 
           style="padding:6px; width:180px; border-radius:5px; border:1px solid #ccc; font-size:14px;">

    <input type="text" id="carianB" placeholder="Cari Kategori B..." 
           style="padding:6px; width:180px; border-radius:5px; border:1px solid #ccc; font-size:14px;">

    <input type="text" id="carianCE" placeholder="Cari Kategori CE..." 
           style="padding:6px; width:180px; border-radius:5px; border:1px solid #ccc; font-size:14px;">
  </div>

  <table id="jadualSyarikat" border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse; text-align:left;">
    <tr style="background:#f2f2f2;">
      <th style="width:50px;">Bil</th>
      <th style="width:200px;">Nama Syarikat</th>
      <th style="width:80px;">Gred</th>
      <th style="width:120px;">Kategori B</th>
      <th style="width:120px;">Kategori CE</th>
      <th style="width:120px;">Tindakan</th>
    </tr>

    <?php
    $sql = "SELECT * FROM syarikat ORDER BY nama_syarikat ASC";
    $result = $sambungan->query($sql);
    $bil = 1;
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>" . $bil++ . "</td>
              <td>" . htmlspecialchars($row['nama_syarikat']) . "</td>
              <td>" . htmlspecialchars($row['gred']) . "</td>
              <td>" . htmlspecialchars($row['kategori_b']) . "</td>
              <td>" . htmlspecialchars($row['kategori_ce']) . "</td>
              <td class='tindakan'>
                <select onchange=\"handleAction(this, {$row['id']})\" style='padding:4px; border-radius:5px; font-size:13px;'>
                  <option value=\"\">-- Pilih --</option>
                  <option value=\"lihat\">Lihat</option>
                  <option value=\"edit\">Edit</option>
                  <option value=\"padam\">Padam</option>
                </select>
              </td>
            </tr>";
    }
    ?>
  </table>
</div>

<script>
function filterTable() {
    var namaInput = document.getElementById("carianNama").value.toLowerCase().trim();
    var bInput = document.getElementById("carianB").value.toLowerCase().trim();
    var ceInput = document.getElementById("carianCE").value.toLowerCase().trim();

    var rows = document.querySelectorAll("#jadualSyarikat tr");

    for (var i = 1; i < rows.length; i++) { // skip header
        var nama = rows[i].cells[1].textContent.toLowerCase();
        var b = rows[i].cells[3].textContent.toLowerCase();
        var ce = rows[i].cells[4].textContent.toLowerCase();

        var matchNama = nama.includes(namaInput);
        var matchB = b.includes(bInput);
        var matchCE = ce.includes(ceInput);

        rows[i].style.display = (matchNama && matchB && matchCE) ? "" : "none";
    }
}

document.getElementById("carianNama").addEventListener("input", filterTable);
document.getElementById("carianB").addEventListener("input", filterTable);
document.getElementById("carianCE").addEventListener("input", filterTable);

function handleAction(select, id) {
    var value = select.value;
    if (value === "lihat") {
        window.location.href = "syarikat_maklumat.php?id=" + id;
    } else if (value === "edit") {
        window.location.href = "edit.php?id=" + id;
    } else if (value === "padam") {
        if (confirm("Padam syarikat ini?")) {
            window.location.href = "padam.php?id=" + id;
        } else {
            select.value = ""; // reset balik kalau cancel
        }
    }
}
</script>

