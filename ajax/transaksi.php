<?php
include '../config.php';

$q = $conn->query("
SELECT t.id_transaksi, t.tanggal, u.nama_unit, t.tipe, b.nama_barang, d.jumlah
FROM transaksi t
JOIN transaksi_detail d ON t.id_transaksi=d.id_transaksi
JOIN barang b ON d.id_barang=b.id_barang
LEFT JOIN unit u ON t.unit_asal=u.id_unit
ORDER BY t.tanggal DESC LIMIT 10
");

echo "<h6>Transaksi</h6>";
echo "<table class='table table-sm table-bordered'>";

while ($d = $q->fetch_assoc()) {
    echo "<tr>
    <td>$d[id_transaksi]</td>
    <td>$d[nama_barang]</td>
    <td>$d[jumlah]</td>
    </tr>";
}

echo "</table>";
